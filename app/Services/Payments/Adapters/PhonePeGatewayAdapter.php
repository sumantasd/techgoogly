<?php

namespace App\Services\Payments\Adapters;

use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\PaymentRefund;
use App\Services\Payments\Contracts\PaymentGatewayAdapterInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PhonePeGatewayAdapter implements PaymentGatewayAdapterInterface
{
    public function code(): string
    {
        return 'phonepe';
    }

    public function displayName(): string
    {
        return 'PhonePe';
    }

    private function baseUrl(PaymentGatewayConfig $config): string
    {
        return $config->mode === 'live'
            ? 'https://api.phonepe.com/apis/hermes'
            : 'https://api-preprod.phonepe.com/apis/pg-sandbox';
    }

    public function createOrder(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, array $context = []): array
    {
        $creds = $config->credentials ?? [];
        $merchantId = trim((string) ($creds['merchant_id'] ?? ''));
        $saltKey = trim((string) ($creds['salt_key'] ?? ''));
        $saltIndex = trim((string) ($creds['salt_index'] ?? '1'));

        if ($merchantId === '' || $saltKey === '') {
            throw new RuntimeException('PhonePe credentials are not configured.');
        }

        $amountPaise = (int) round(((float) $txn->total_amount) * 100);
        $merchantTxnId = $txn->transaction_uid;

        $payloadArr = [
            'merchantId' => $merchantId,
            'merchantTransactionId' => $merchantTxnId,
            'merchantUserId' => 'CUST_' . $txn->customer_id,
            'amount' => $amountPaise,
            'redirectUrl' => $context['redirect_url'] ?? url('/client/payments'),
            'redirectMode' => 'POST',
            'callbackUrl' => $context['webhook_url'] ?? url('/webhooks/payments/phonepe'),
            'paymentInstrument' => ['type' => 'PAY_PAGE'],
        ];

        $base64Payload = base64_encode((string) json_encode($payloadArr));
        $xVerify = hash('sha256', $base64Payload . '/pg/v1/pay' . $saltKey) . '###' . $saltIndex;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-VERIFY' => $xVerify,
        ])->timeout(15)->post($this->baseUrl($config) . '/pg/v1/pay', [
            'request' => $base64Payload,
        ]);

        if (!$response->successful()) {
            throw new RuntimeException('PhonePe order creation failed: ' . $response->body());
        }

        $body = $response->json() ?? [];
        if (empty($body['success'])) {
            throw new RuntimeException('PhonePe rejected order creation: ' . ($body['message'] ?? 'Unknown error'));
        }

        $redirectUrl = (string) ($body['data']['instrumentResponse']['redirectInfo']['url'] ?? '');

        return [
            'gateway_order_id' => $merchantTxnId,
            'checkout_payload' => [
                'gateway' => 'phonepe',
                'merchant_transaction_id' => $merchantTxnId,
                'amount' => $amountPaise,
                'currency' => 'INR',
                'redirect_url' => $redirectUrl,
            ],
        ];
    }

    public function verifyCallbackSignature(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, array $payload): bool
    {
        $creds = $config->credentials ?? [];
        $merchantId = trim((string) ($creds['merchant_id'] ?? ''));
        $saltKey = trim((string) ($creds['salt_key'] ?? ''));
        $saltIndex = trim((string) ($creds['salt_index'] ?? '1'));

        if ($merchantId === '' || $saltKey === '') {
            return false;
        }

        $merchantTxnId = (string) ($payload['transactionId'] ?? $payload['merchantTransactionId'] ?? $txn->gateway_order_id ?? '');
        if ($merchantTxnId === '' || ($txn->gateway_order_id && !hash_equals($txn->gateway_order_id, $merchantTxnId))) {
            return false;
        }

        // If checksum + response is provided, verify checksum first
        if (!empty($payload['response']) && !empty($payload['checksum'])) {
            $expected = hash('sha256', (string) $payload['response'] . $saltKey) . '###' . $saltIndex;
            if (!hash_equals($expected, (string) $payload['checksum'])) {
                return false;
            }
        }

        // Always confirm status server-side with PhonePe status API
        $path = "/pg/v1/status/{$merchantId}/{$merchantTxnId}";
        $xVerify = hash('sha256', $path . $saltKey) . '###' . $saltIndex;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-VERIFY' => $xVerify,
            'X-MERCHANT-ID' => $merchantId,
        ])->timeout(15)->get($this->baseUrl($config) . $path);

        if (!$response->successful()) {
            return false;
        }

        $body = $response->json() ?? [];
        return !empty($body['success']) && ($body['code'] ?? '') === 'PAYMENT_SUCCESS';
    }

    public function verifyWebhookSignature(PaymentGatewayConfig $config, string $rawBody, array $headers): bool
    {
        $creds = $config->credentials ?? [];
        $saltKey = trim((string) ($creds['salt_key'] ?? ''));
        $saltIndex = trim((string) ($creds['salt_index'] ?? '1'));
        if ($saltKey === '') {
            return false;
        }

        $xVerify = '';
        foreach ($headers as $k => $v) {
            if (strtolower((string) $k) === 'x-verify') {
                $xVerify = is_array($v) ? (string) ($v[0] ?? '') : (string) $v;
                break;
            }
        }

        if ($xVerify === '') {
            return false;
        }

        $decoded = json_decode($rawBody, true);
        $base64Response = is_array($decoded) ? (string) ($decoded['response'] ?? '') : '';
        if ($base64Response === '') {
            return false;
        }

        $expected = hash('sha256', $base64Response . $saltKey) . '###' . $saltIndex;
        return hash_equals($expected, $xVerify);
    }

    public function parseWebhookEvent(array $payload): array
    {
        $decoded = [];
        if (!empty($payload['response']) && is_string($payload['response'])) {
            $json = base64_decode($payload['response'], true);
            $decoded = is_string($json) ? (json_decode($json, true) ?? []) : [];
        } else {
            $decoded = $payload;
        }

        $code = (string) ($decoded['code'] ?? '');
        $data = $decoded['data'] ?? [];

        $status = match ($code) {
            'PAYMENT_SUCCESS' => 'captured',
            'PAYMENT_ERROR', 'PAYMENT_DECLINED' => 'failed',
            'PAYMENT_PENDING' => 'pending',
            default => 'pending',
        };

        return [
            'event' => $code ?: 'phonepe.callback',
            'gateway_order_id' => isset($data['merchantTransactionId']) ? (string) $data['merchantTransactionId'] : null,
            'gateway_payment_id' => isset($data['transactionId']) ? (string) $data['transactionId'] : null,
            'status' => $status,
            'amount_paise' => isset($data['amount']) ? (int) $data['amount'] : null,
        ];
    }

    public function initiateRefund(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, PaymentRefund $refund): array
    {
        $creds = $config->credentials ?? [];
        $merchantId = trim((string) ($creds['merchant_id'] ?? ''));
        $saltKey = trim((string) ($creds['salt_key'] ?? ''));
        $saltIndex = trim((string) ($creds['salt_index'] ?? '1'));

        if ($merchantId === '' || $saltKey === '') {
            throw new RuntimeException('PhonePe credentials are not configured for refund.');
        }

        $payloadArr = [
            'merchantId' => $merchantId,
            'merchantUserId' => 'CUST_' . $txn->customer_id,
            'originalTransactionId' => $txn->gateway_order_id,
            'merchantTransactionId' => $refund->refund_reference,
            'amount' => (int) round(((float) $refund->amount) * 100),
            'callbackUrl' => url('/webhooks/payments/phonepe'),
        ];

        $base64Payload = base64_encode((string) json_encode($payloadArr));
        $xVerify = hash('sha256', $base64Payload . '/pg/v1/refund' . $saltKey) . '###' . $saltIndex;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-VERIFY' => $xVerify,
        ])->timeout(15)->post($this->baseUrl($config) . '/pg/v1/refund', [
            'request' => $base64Payload,
        ]);

        if (!$response->successful()) {
            return [
                'gateway_refund_id' => null,
                'status' => 'failed',
                'raw' => ['error' => $response->body(), 'http_status' => $response->status()],
            ];
        }

        $body = $response->json() ?? [];
        $ok = !empty($body['success']);

        return [
            'gateway_refund_id' => (string) ($body['data']['merchantTransactionId'] ?? $refund->refund_reference),
            'status' => $ok ? 'processing' : 'failed',
            'raw' => $body,
        ];
    }

    public function testConfiguration(PaymentGatewayConfig $config): array
    {
        $creds = $config->credentials ?? [];
        $merchantId = trim((string) ($creds['merchant_id'] ?? ''));
        $saltKey = trim((string) ($creds['salt_key'] ?? ''));
        $saltIndex = trim((string) ($creds['salt_index'] ?? '1'));

        if ($merchantId === '' || $saltKey === '' || $saltIndex === '') {
            return ['ok' => false, 'message' => 'Merchant ID, Salt Key, and Salt Index are required.'];
        }

        return ['ok' => true, 'message' => 'PhonePe configuration validated (' . strtoupper($config->mode) . ' mode).'];
    }
}

<?php

namespace App\Services\Payments\Adapters;

use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\PaymentRefund;
use App\Services\Payments\Contracts\PaymentGatewayAdapterInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RazorpayGatewayAdapter implements PaymentGatewayAdapterInterface
{
    public function code(): string
    {
        return 'razorpay';
    }

    public function displayName(): string
    {
        return 'Razorpay';
    }

    public function createOrder(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, array $context = []): array
    {
        $creds = $config->credentials ?? [];
        $keyId = trim((string) ($creds['key_id'] ?? ''));
        $keySecret = trim((string) ($creds['key_secret'] ?? ''));

        if ($keyId === '' || $keySecret === '') {
            throw new RuntimeException('Razorpay credentials are not configured.');
        }

        $amountPaise = (int) round(((float) $txn->total_amount) * 100);

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->acceptJson()
            ->timeout(15)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountPaise,
                'currency' => strtoupper($txn->currency ?: 'INR'),
                'receipt' => $txn->transaction_uid,
                'notes' => [
                    'transaction_uid' => $txn->transaction_uid,
                    'payment_category' => $txn->payment_category,
                    'invoice_id' => (string) ($txn->invoice_id ?? ''),
                ],
            ]);

        if (!$response->successful()) {
            throw new RuntimeException('Razorpay order creation failed: ' . $response->body());
        }

        $body = $response->json() ?? [];
        $orderId = (string) ($body['id'] ?? '');
        if ($orderId === '') {
            throw new RuntimeException('Razorpay did not return an order ID.');
        }

        return [
            'gateway_order_id' => $orderId,
            'checkout_payload' => [
                'gateway' => 'razorpay',
                'key_id' => $keyId,
                'order_id' => $orderId,
                'amount' => $amountPaise,
                'currency' => strtoupper($txn->currency ?: 'INR'),
                'name' => 'Tech Googly',
                'description' => $context['description'] ?? ('Payment ' . $txn->transaction_uid),
                'prefill' => [
                    'name' => $context['customer_name'] ?? '',
                    'email' => $context['customer_email'] ?? '',
                    'contact' => $context['customer_phone'] ?? '',
                ],
            ],
        ];
    }

    public function verifyCallbackSignature(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, array $payload): bool
    {
        $creds = $config->credentials ?? [];
        $keySecret = trim((string) ($creds['key_secret'] ?? ''));
        if ($keySecret === '') {
            return false;
        }

        $orderId = (string) ($payload['razorpay_order_id'] ?? $txn->gateway_order_id ?? '');
        $paymentId = (string) ($payload['razorpay_payment_id'] ?? '');
        $signature = (string) ($payload['razorpay_signature'] ?? '');

        if ($orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }

        if ($txn->gateway_order_id && !hash_equals($txn->gateway_order_id, $orderId)) {
            return false;
        }

        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);
        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(PaymentGatewayConfig $config, string $rawBody, array $headers): bool
    {
        $secret = trim((string) ($config->webhook_secret ?? ''));
        if ($secret === '') {
            return false;
        }

        $signature = '';
        foreach ($headers as $k => $v) {
            if (strtolower((string) $k) === 'x-razorpay-signature') {
                $signature = is_array($v) ? (string) ($v[0] ?? '') : (string) $v;
                break;
            }
        }

        if ($signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);
        return hash_equals($expected, $signature);
    }

    public function parseWebhookEvent(array $payload): array
    {
        $event = (string) ($payload['event'] ?? '');
        $entity = $payload['payload']['payment']['entity'] ?? [];

        $status = match ($event) {
            'payment.captured', 'order.paid' => 'captured',
            'payment.authorized' => 'authorized',
            'payment.failed' => 'failed',
            'refund.processed' => 'refunded',
            default => (string) ($entity['status'] ?? 'pending'),
        };

        return [
            'event' => $event,
            'gateway_order_id' => isset($entity['order_id']) ? (string) $entity['order_id'] : null,
            'gateway_payment_id' => isset($entity['id']) ? (string) $entity['id'] : null,
            'status' => $status,
            'amount_paise' => isset($entity['amount']) ? (int) $entity['amount'] : null,
        ];
    }

    public function initiateRefund(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, PaymentRefund $refund): array
    {
        $creds = $config->credentials ?? [];
        $keyId = trim((string) ($creds['key_id'] ?? ''));
        $keySecret = trim((string) ($creds['key_secret'] ?? ''));

        if ($keyId === '' || $keySecret === '' || !$txn->gateway_payment_id) {
            throw new RuntimeException('Missing Razorpay credentials or payment ID for refund.');
        }

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->acceptJson()
            ->timeout(15)
            ->post("https://api.razorpay.com/v1/payments/{$txn->gateway_payment_id}/refund", [
                'amount' => (int) round(((float) $refund->amount) * 100),
                'notes' => [
                    'refund_reference' => $refund->refund_reference,
                    'reason' => $refund->reason,
                ],
            ]);

        if (!$response->successful()) {
            return [
                'gateway_refund_id' => null,
                'status' => 'failed',
                'raw' => ['error' => $response->body(), 'http_status' => $response->status()],
            ];
        }

        $body = $response->json() ?? [];
        return [
            'gateway_refund_id' => (string) ($body['id'] ?? ''),
            'status' => ($body['status'] ?? '') === 'processed' ? 'processed' : 'processing',
            'raw' => $body,
        ];
    }

    public function testConfiguration(PaymentGatewayConfig $config): array
    {
        $creds = $config->credentials ?? [];
        $keyId = trim((string) ($creds['key_id'] ?? ''));
        $keySecret = trim((string) ($creds['key_secret'] ?? ''));

        if ($keyId === '' || $keySecret === '') {
            return ['ok' => false, 'message' => 'Key ID and Key Secret are required.'];
        }

        if ($config->mode === 'test' && !str_starts_with($keyId, 'rzp_test_')) {
            return ['ok' => false, 'message' => 'Test mode requires a key starting with rzp_test_.'];
        }

        if ($config->mode === 'live' && !str_starts_with($keyId, 'rzp_live_')) {
            return ['ok' => false, 'message' => 'Live mode requires a key starting with rzp_live_.'];
        }

        return ['ok' => true, 'message' => 'Razorpay configuration format validated (' . strtoupper($config->mode) . ' mode).'];
    }
}

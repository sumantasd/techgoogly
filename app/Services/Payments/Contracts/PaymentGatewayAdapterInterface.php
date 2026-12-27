<?php

namespace App\Services\Payments\Contracts;

use App\Models\PaymentGatewayConfig;
use App\Models\PaymentGatewayTransaction;
use App\Models\PaymentRefund;

interface PaymentGatewayAdapterInterface
{
    public function code(): string;

    public function displayName(): string;

    /**
     * Create a gateway order/checkout session and return normalized order & public checkout payload.
     *
     * @return array{gateway_order_id: string, checkout_payload: array}
     */
    public function createOrder(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, array $context = []): array;

    /**
     * Verify frontend/redirect callback signature server-side.
     */
    public function verifyCallbackSignature(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, array $payload): bool;

    /**
     * Verify incoming webhook signature using raw request body & headers.
     */
    public function verifyWebhookSignature(PaymentGatewayConfig $config, string $rawBody, array $headers): bool;

    /**
     * Normalize webhook payload into a standard event array.
     *
     * @return array{event: string, gateway_order_id: ?string, gateway_payment_id: ?string, status: string, amount_paise: ?int}
     */
    public function parseWebhookEvent(array $payload): array;

    /**
     * Initiate a refund via the gateway API.
     *
     * @return array{gateway_refund_id: ?string, status: string, raw: array}
     */
    public function initiateRefund(PaymentGatewayConfig $config, PaymentGatewayTransaction $txn, PaymentRefund $refund): array;

    /**
     * Validate gateway configuration without creating any charge.
     *
     * @return array{ok: bool, message: string}
     */
    public function testConfiguration(PaymentGatewayConfig $config): array;
}

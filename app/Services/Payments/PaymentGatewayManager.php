<?php

namespace App\Services\Payments;

use App\Models\PaymentGatewayConfig;
use App\Services\Payments\Adapters\PhonePeGatewayAdapter;
use App\Services\Payments\Adapters\RazorpayGatewayAdapter;
use App\Services\Payments\Contracts\PaymentGatewayAdapterInterface;
use RuntimeException;

class PaymentGatewayManager
{
    public function adapterFor(string $gatewayCode): PaymentGatewayAdapterInterface
    {
        return match ($gatewayCode) {
            'razorpay' => app(RazorpayGatewayAdapter::class),
            'phonepe' => app(PhonePeGatewayAdapter::class),
            default => throw new RuntimeException("Unsupported payment gateway: {$gatewayCode}"),
        };
    }

    public function activeConfig(): ?PaymentGatewayConfig
    {
        return PaymentGatewayConfig::where('is_active', true)
            ->where('is_enabled', true)
            ->first();
    }

    /**
     * @return array{config: PaymentGatewayConfig, adapter: PaymentGatewayAdapterInterface}
     */
    public function resolveActive(): array
    {
        $config = $this->activeConfig();
        if (!$config) {
            throw new RuntimeException('Online payments are currently disabled or no active gateway is configured.');
        }

        return [
            'config' => $config,
            'adapter' => $this->adapterFor($config->gateway_code),
        ];
    }
}

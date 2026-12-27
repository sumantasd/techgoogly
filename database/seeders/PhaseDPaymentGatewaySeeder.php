<?php

namespace Database\Seeders;

use App\Models\PaymentGatewayConfig;
use App\Models\PlatformFeeSetting;
use Illuminate\Database\Seeder;

class PhaseDPaymentGatewaySeeder extends Seeder
{
    public function run(): void
    {
        PaymentGatewayConfig::firstOrCreate(
            ['gateway_code' => 'razorpay'],
            [
                'display_name' => 'Razorpay',
                'is_active' => true,
                'is_enabled' => false,
                'mode' => 'test',
            ]
        );

        PaymentGatewayConfig::firstOrCreate(
            ['gateway_code' => 'phonepe'],
            [
                'display_name' => 'PhonePe',
                'is_active' => false,
                'is_enabled' => false,
                'mode' => 'test',
            ]
        );

        PlatformFeeSetting::current();
    }
}

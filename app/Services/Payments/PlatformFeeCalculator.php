<?php

namespace App\Services\Payments;

use App\Models\PlatformFeeSetting;

class PlatformFeeCalculator
{
    /**
     * Calculate customer-facing platform fee and GST on platform fee.
     *
     * @return array{
     *   base_amount: float,
     *   platform_fee_amount: float,
     *   platform_fee_gst_amount: float,
     *   total_payable_amount: float,
     *   fee_applied: bool,
     *   fee_type: string,
     *   gst_rate: float
     * }
     */
    public function calculate(float $baseAmount, string $category, ?PlatformFeeSetting $setting = null): array
    {
        $base = round(max(0.0, $baseAmount), 2);
        $setting = $setting ?? PlatformFeeSetting::current();

        $enabledCategories = $setting->enabled_categories ?? [];
        $categoryEnabled = in_array($category, $enabledCategories, true);

        if (!$setting->is_enabled || !$categoryEnabled || $base <= 0.0) {
            return [
                'base_amount' => $base,
                'platform_fee_amount' => 0.00,
                'platform_fee_gst_amount' => 0.00,
                'total_payable_amount' => $base,
                'fee_applied' => false,
                'fee_type' => $setting->fee_type ?? 'percentage',
                'gst_rate' => (float) ($setting->gst_rate ?? 0.00),
            ];
        }

        $rawFee = $setting->fee_type === 'fixed'
            ? (float) $setting->fixed_amount
            : ($base * ((float) $setting->percentage_value / 100.0));

        $fee = $this->applyRounding($rawFee, $setting->rounding_mode ?? 'nearest');
        $gstRate = max(0.0, (float) $setting->gst_rate);
        $gst = $this->applyRounding($fee * ($gstRate / 100.0), $setting->rounding_mode ?? 'nearest');
        $total = round($base + $fee + $gst, 2);

        return [
            'base_amount' => $base,
            'platform_fee_amount' => $fee,
            'platform_fee_gst_amount' => $gst,
            'total_payable_amount' => $total,
            'fee_applied' => $fee > 0.0,
            'fee_type' => $setting->fee_type,
            'gst_rate' => $gstRate,
        ];
    }

    private function applyRounding(float $value, string $mode): float
    {
        return match ($mode) {
            'ceil' => ceil($value * 100.0) / 100.0,
            'floor' => floor($value * 100.0) / 100.0,
            default => round($value, 2),
        };
    }
}

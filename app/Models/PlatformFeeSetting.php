<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformFeeSetting extends Model
{
    public const CATEGORIES = [
        'invoice' => 'Service & General Invoices',
        'milestone' => 'Project Milestones',
        'domain_renewal' => 'Domain Renewals',
        'hosting_renewal' => 'Hosting & VPS Renewals',
        'ssl_renewal' => 'SSL Certificate Renewals',
        'maintenance_amc' => 'Maintenance & AMC',
        'api_integration' => 'API & Integration Charges',
        'other' => 'Other Service Charges',
    ];

    protected $fillable = [
        'is_enabled',
        'fee_type',
        'percentage_value',
        'fixed_amount',
        'gst_rate',
        'rounding_mode',
        'enabled_categories',
        'updated_by',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'percentage_value' => 'decimal:2',
        'fixed_amount' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'enabled_categories' => 'array',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'is_enabled' => false,
            'fee_type' => 'percentage',
            'percentage_value' => 0.00,
            'fixed_amount' => 0.00,
            'gst_rate' => 18.00,
            'rounding_mode' => 'nearest',
            'enabled_categories' => [],
        ]);
    }
}

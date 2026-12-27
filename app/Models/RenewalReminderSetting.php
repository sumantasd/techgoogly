<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenewalReminderSetting extends Model
{
    protected $fillable = [
        'enabled',
        'before_intervals',
        'after_intervals',
        'recurring_overdue_every_days',
        'enabled_service_types',
        'auto_create_maintenance_invoice',
        'updated_by',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'before_intervals' => 'array',
        'after_intervals' => 'array',
        'recurring_overdue_every_days' => 'integer',
        'enabled_service_types' => 'array',
        'auto_create_maintenance_invoice' => 'boolean',
    ];

    public static function current(): self
    {
        return static::first() ?? static::create([
            'enabled' => true,
            'before_intervals' => [30, 15, 7, 3, 0],
            'after_intervals' => [1, 3, 7],
            'recurring_overdue_every_days' => 7,
            'enabled_service_types' => [
                'domain' => true,
                'hosting' => true,
                'ssl' => true,
                'maintenance_monthly' => true,
                'maintenance_quarterly' => true,
                'maintenance_half_yearly' => true,
                'amc_yearly' => true,
                'sms_gateway' => true,
                'whatsapp_api' => true,
                'email_service' => true,
                'software_license' => true,
                'other' => true,
            ],
            'auto_create_maintenance_invoice' => true,
        ]);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

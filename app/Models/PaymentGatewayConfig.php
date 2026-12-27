<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentGatewayConfig extends Model
{
    protected $fillable = [
        'gateway_code',
        'display_name',
        'is_active',
        'is_enabled',
        'mode',
        'credentials',
        'webhook_secret',
        'last_tested_at',
        'last_test_status',
        'last_test_message',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_enabled' => 'boolean',
        'credentials' => 'encrypted:array',
        'webhook_secret' => 'encrypted',
        'last_tested_at' => 'datetime',
    ];

    protected $hidden = [
        'credentials',
        'webhook_secret',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function maskValue(?string $value): string
    {
        if (!$value) {
            return 'Not configured';
        }
        $len = strlen($value);
        if ($len <= 6) {
            return str_repeat('•', $len);
        }
        return substr($value, 0, 3) . str_repeat('•', max(4, $len - 7)) . substr($value, -4);
    }

    public function maskedCredentials(): array
    {
        $creds = $this->credentials ?? [];
        $masked = [];
        foreach ($creds as $key => $val) {
            $masked[$key] = is_string($val) ? static::maskValue($val) : '••••';
        }
        return $masked;
    }
}

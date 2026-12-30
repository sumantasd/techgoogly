<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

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

    /**
     * Safely decrypt the raw credentials payload without throwing DecryptException.
     */
    public function safeCredentials(): array
    {
        $raw = $this->getRawOriginal('credentials');
        if ($raw === null || $raw === '') {
            return [];
        }

        try {
            $decoded = json_decode(Crypt::decryptString((string) $raw), true);
            return is_array($decoded) ? $decoded : [];
        } catch (DecryptException) {
            return [];
        }
    }

    /**
     * Safely decrypt the raw webhook_secret payload without throwing DecryptException.
     */
    public function safeWebhookSecret(): ?string
    {
        $raw = $this->getRawOriginal('webhook_secret');
        if ($raw === null || $raw === '') {
            return null;
        }

        try {
            return Crypt::decryptString((string) $raw);
        } catch (DecryptException) {
            return null;
        }
    }

    public function hasUndecryptableCredentials(): bool
    {
        $raw = $this->getRawOriginal('credentials');
        if ($raw === null || $raw === '') {
            return false;
        }

        try {
            $decoded = json_decode(Crypt::decryptString((string) $raw), true);
            return !is_array($decoded);
        } catch (DecryptException) {
            return true;
        }
    }

    public function hasUndecryptableWebhookSecret(): bool
    {
        $raw = $this->getRawOriginal('webhook_secret');
        if ($raw === null || $raw === '') {
            return false;
        }

        try {
            Crypt::decryptString((string) $raw);
            return false;
        } catch (DecryptException) {
            return true;
        }
    }

    public function maskedCredentials(): array
    {
        $creds = $this->safeCredentials();
        $masked = [];
        foreach ($creds as $key => $val) {
            $masked[$key] = is_string($val) ? static::maskValue($val) : '••••';
        }
        return $masked;
    }
}

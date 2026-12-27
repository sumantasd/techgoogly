<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceRenewal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'project_id',
        'renewable_type',
        'renewable_id',
        'renewal_number',
        'service_category',
        'billing_cycle',
        'period_start_date',
        'period_end_date',
        'due_date',
        'next_expiry_date',
        'amount',
        'currency',
        'invoice_id',
        'payment_status',
        'reminders_stopped_at',
        'stop_reason',
        'renewed_at',
        'status',
    ];

    protected $casts = [
        'period_start_date' => 'date',
        'period_end_date' => 'date',
        'due_date' => 'date',
        'next_expiry_date' => 'date',
        'amount' => 'decimal:2',
        'reminders_stopped_at' => 'datetime',
        'renewed_at' => 'datetime',
    ];

    public static function generateNumber(string $prefix = 'REN'): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return $prefix . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function getServiceNameAttribute(): string
    {
        $r = $this->renewable;
        if ($r) {
            return (string) ($r->domain_name ?? $r->service_name ?? $r->server_name ?? $r->provider_name ?? $r->contract_name ?? $r->title ?? $this->renewal_number);
        }
        return (string) ($this->attributes['service_name'] ?? $this->renewal_number);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function renewable(): MorphTo
    {
        return $this->morphTo();
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function reminderLogs(): HasMany
    {
        return $this->hasMany(RenewalReminderLog::class);
    }
}

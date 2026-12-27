<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentGatewayTransaction extends Model
{
    protected $fillable = [
        'transaction_uid',
        'customer_id',
        'invoice_id',
        'payment_id',
        'service_renewal_id',
        'project_milestone_id',
        'initiated_by',
        'gateway_code',
        'mode',
        'payment_category',
        'gateway_order_id',
        'gateway_payment_id',
        'idempotency_key',
        'base_amount',
        'platform_fee_amount',
        'platform_fee_gst_amount',
        'total_amount',
        'currency',
        'status',
        'verified_server_side',
        'webhook_verified',
        'failure_reason',
        'checkout_payload',
        'callback_payload',
        'webhook_payload',
        'paid_at',
        'expires_at',
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'platform_fee_amount' => 'decimal:2',
        'platform_fee_gst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'verified_server_side' => 'boolean',
        'webhook_verified' => 'boolean',
        'checkout_payload' => 'array',
        'callback_payload' => 'array',
        'webhook_payload' => 'array',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public static function generateUid(): string
    {
        $next = ((int) static::max('id')) + 1;
        return 'TXN-' . date('Y') . '-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function serviceRenewal(): BelongsTo
    {
        return $this->belongsTo(ServiceRenewal::class);
    }

    public function projectMilestone(): BelongsTo
    {
        return $this->belongsTo(ProjectMilestone::class);
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(PaymentRefund::class, 'gateway_transaction_id')->latest('id');
    }
}

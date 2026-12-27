<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'payment_reference',
        'invoice_id',
        'customer_id',
        'recorded_by',
        'verified_by',
        'rejected_by',
        'amount',
        'currency',
        'payment_method',
        'gateway_code',
        'gateway_order_id',
        'gateway_payment_id',
        'payment_category',
        'transaction_reference',
        'idempotency_key',
        'payment_date',
        'status',
        'gateway_status',
        'base_amount',
        'platform_fee_amount',
        'platform_fee_gst_amount',
        'total_charged_amount',
        'refunded_amount',
        'project_milestone_id',
        'verified_at',
        'rejected_at',
        'internal_notes',
        'proof_path',
        'rejection_reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'base_amount' => 'decimal:2',
        'platform_fee_amount' => 'decimal:2',
        'platform_fee_gst_amount' => 'decimal:2',
        'total_charged_amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'payment_date' => 'date',
        'verified_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public static function generateReference(string $prefix = 'PAY'): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return $prefix . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function rejecter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class);
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(ProjectMilestone::class, 'project_milestone_id');
    }

    public function gatewayTransaction(): HasOne
    {
        return $this->hasOne(PaymentGatewayTransaction::class, 'payment_id');
    }

    public function refunds(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PaymentRefund::class, 'payment_id')->latest('id');
    }
}

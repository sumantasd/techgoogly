<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnerCommission extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'payable' => 'Payable',
        'paid' => 'Paid',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
        'adjusted' => 'Adjusted',
    ];

    protected $fillable = [
        'commission_code',
        'partner_id',
        'customer_id',
        'project_id',
        'quotation_id',
        'invoice_id',
        'payment_id',
        'partner_payout_id',
        'commission_type',
        'commission_rate',
        'calculation_basis',
        'is_project_override',
        'base_amount',
        'commission_amount',
        'paid_amount',
        'balance_amount',
        'adjusted_amount',
        'adjustment_reason',
        'currency',
        'status',
        'earned_at',
        'approved_by',
        'approved_at',
        'payable_at',
        'rejected_by',
        'rejected_at',
        'cancelled_at',
        'rejection_reason',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'base_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'earned_at' => 'date',
        'approved_at' => 'datetime',
        'payable_at' => 'datetime',
        'rejected_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'is_project_override' => 'boolean',
        'adjusted_amount' => 'decimal:2',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'COM-' . date('Y') . '-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(ChannelPartner::class, 'partner_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function payout(): BelongsTo
    {
        return $this->belongsTo(PartnerPayout::class, 'partner_payout_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}

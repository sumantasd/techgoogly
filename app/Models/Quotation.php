<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'quotation_number',
        'customer_id',
        'project_id',
        'created_by',
        'title',
        'currency',
        'subtotal',
        'discount_type',
        'discount_value',
        'discount_amount',
        'tax_type',
        'cgst_rate',
        'sgst_rate',
        'igst_rate',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'tax_amount',
        'grand_total',
        'valid_until',
        'terms_conditions',
        'customer_notes',
        'internal_notes',
        'status',
        'sent_at',
        'viewed_at',
        'responded_at',
        'responded_by_user_id',
        'approval_method',
        'approved_by_user_id',
        'approved_at',
        'approval_notes',
        'rejection_reason',
        'converted_at',
        'partner_commission_enabled',
        'commission_partner_id',
        'commission_type',
        'commission_value',
        'commission_basis',
        'commission_notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'cgst_rate' => 'decimal:2',
        'sgst_rate' => 'decimal:2',
        'igst_rate' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'valid_until' => 'date',
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
        'responded_at' => 'datetime',
        'approved_at' => 'datetime',
        'converted_at' => 'datetime',
        'partner_commission_enabled' => 'boolean',
        'commission_value' => 'decimal:2',
    ];

    public static function generateNumber(string $prefix = 'QTN'): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return $prefix . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by_user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function commissionPartner(): BelongsTo
    {
        return $this->belongsTo(ChannelPartner::class, 'commission_partner_id');
    }

    public function convertedProject(): HasOne
    {
        return $this->hasOne(Project::class, 'quotation_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->latest('id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'sent' => 'Sent',
            'viewed', 'pending_approval' => 'Pending Customer Approval',
            'accepted' => 'Accepted by Customer',
            'rejected' => 'Rejected by Customer',
            'admin_approved' => 'Approved by Admin',
            'converted_to_project' => 'Converted to Project',
            'converted', 'converted_to_invoice' => 'Converted to Invoice',
            default => ucfirst(str_replace('_', ' ', (string) $this->status)),
        };
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'sent', 'viewed', 'pending_approval'], true);
    }

    public function isPendingApproval(): bool
    {
        return in_array($this->status, ['sent', 'viewed', 'pending_approval'], true);
    }

    public function isApproved(): bool
    {
        return in_array($this->status, ['accepted', 'admin_approved'], true);
    }

    public function canConvertToProject(): bool
    {
        return $this->isApproved()
            && $this->project_id === null
            && $this->convertedProject === null
            && $this->invoice === null;
    }

    public function canConvertToInvoice(): bool
    {
        return $this->isApproved()
            && $this->invoice === null
            && $this->project_id === null
            && $this->convertedProject === null;
    }
}

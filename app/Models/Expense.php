<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'partially_paid' => 'Partially Paid',
        'paid' => 'Paid',
        'archived' => 'Archived',
    ];

    public const TAX_TYPES = [
        'none' => 'No GST / Tax',
        'cgst_sgst' => 'CGST + SGST',
        'igst' => 'IGST',
        'flat' => 'Flat Tax %',
    ];

    public const PAYMENT_METHODS = [
        'bank_transfer' => 'Bank Transfer (NEFT/RTGS/IMPS)',
        'upi' => 'UPI',
        'corporate_card' => 'Corporate Card',
        'cash' => 'Cash',
        'cheque' => 'Cheque',
        'auto_debit' => 'Auto Debit',
        'other' => 'Other',
    ];

    protected $fillable = [
        'expense_code',
        'title',
        'description',
        'expense_category_id',
        'vendor_id',
        'recurring_expense_id',
        'vendor_bill_id',
        'expense_date',
        'period_key_date',
        'subtotal_amount',
        'tax_type',
        'tax_rate',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'balance_amount',
        'currency',
        'status',
        'payment_method',
        'payment_reference',
        'attachment_path',
        'attachment_name',
        'internal_notes',
        'rejection_reason',
        'created_by',
        'submitted_by',
        'submitted_at',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'paid_at',
        'is_locked',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'period_key_date' => 'date',
        'subtotal_amount' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'paid_at' => 'datetime',
        'is_locked' => 'boolean',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'EXP-' . date('Y') . '-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function recurringExpense(): BelongsTo
    {
        return $this->belongsTo(RecurringExpense::class);
    }

    public function vendorBill(): BelongsTo
    {
        return $this->belongsTo(VendorBill::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ExpensePayment::class)->latest('payment_date');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ExpenseHistory::class)->latest('id');
    }
}

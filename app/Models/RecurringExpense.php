<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecurringExpense extends Model
{
    use HasFactory, SoftDeletes;

    public const BILLING_CYCLES = [
        'monthly' => 'Monthly',
        'quarterly' => 'Quarterly',
        'half_yearly' => 'Half-Yearly',
        'yearly' => 'Yearly',
        'custom' => 'Custom Interval (Days)',
    ];

    public const STATUSES = [
        'active' => 'Active',
        'paused' => 'Paused',
        'completed' => 'Completed',
    ];

    protected $fillable = [
        'expense_code',
        'title',
        'vendor_name',
        'vendor_id',
        'category',
        'expense_category_id',
        'linked_customer_id',
        'billing_cycle',
        'custom_interval_days',
        'estimated_amount',
        'tax_rate',
        'tax_amount',
        'currency',
        'start_date',
        'end_date',
        'next_due_date',
        'last_generated_at',
        'auto_debit',
        'notes',
        'status',
        'created_by',
    ];

    protected $casts = [
        'estimated_amount' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'custom_interval_days' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'next_due_date' => 'date',
        'last_generated_at' => 'datetime',
        'auto_debit' => 'boolean',
    ];

    public static function generateCode(string $prefix = 'REC'): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return $prefix . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function expenseCategory(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function linkedCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'linked_customer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(ExpenseEntry::class)->latest('paid_at');
    }

    public function generatedExpenses(): HasMany
    {
        return $this->hasMany(Expense::class)->latest('expense_date');
    }
}

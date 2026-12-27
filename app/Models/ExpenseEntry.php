<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'recurring_expense_id',
        'period_start',
        'period_end',
        'actual_amount',
        'usage_units',
        'paid_at',
        'payment_reference',
        'receipt_path',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'actual_amount' => 'decimal:2',
        'paid_at' => 'date',
    ];

    public function recurringExpense(): BelongsTo
    {
        return $this->belongsTo(RecurringExpense::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

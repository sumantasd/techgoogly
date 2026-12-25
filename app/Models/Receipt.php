<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'payment_id',
        'invoice_id',
        'customer_id',
        'issued_by',
        'amount_received',
        'currency',
        'payment_method',
        'payment_date',
        'sent_at',
        'notes',
    ];

    protected $casts = [
        'amount_received' => 'decimal:2',
        'payment_date' => 'date',
        'sent_at' => 'datetime',
    ];

    public static function generateNumber(string $prefix = 'RCPT'): string
    {
        $next = ((int) static::max('id')) + 1;
        return $prefix . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}

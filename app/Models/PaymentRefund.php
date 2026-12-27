<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentRefund extends Model
{
    protected $fillable = [
        'refund_reference',
        'payment_id',
        'gateway_transaction_id',
        'invoice_id',
        'customer_id',
        'gateway_code',
        'gateway_refund_id',
        'amount',
        'currency',
        'reason',
        'status',
        'initiated_by',
        'processed_at',
        'gateway_response',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'gateway_response' => 'array',
    ];

    public static function generateReference(): string
    {
        $next = ((int) static::max('id')) + 1;
        return 'RFD-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function gatewayTransaction(): BelongsTo
    {
        return $this->belongsTo(PaymentGatewayTransaction::class, 'gateway_transaction_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }
}

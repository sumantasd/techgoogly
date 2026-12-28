<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnerPayout extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'payout_code',
        'partner_id',
        'amount',
        'currency',
        'payment_method',
        'payment_reference',
        'idempotency_key',
        'payout_date',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payout_date' => 'date',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'PAY-PRT-' . date('Y') . '-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(ChannelPartner::class, 'partner_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(PartnerCommission::class, 'partner_payout_id');
    }

    public function allocatedCommissions()
    {
        return $this->belongsToMany(PartnerCommission::class, 'partner_payout_items', 'partner_payout_id', 'partner_commission_id')
            ->withPivot('allocated_amount')
            ->withTimestamps();
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

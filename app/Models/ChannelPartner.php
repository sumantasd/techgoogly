<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChannelPartner extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'channel_partners';

    protected $fillable = [
        'user_id',
        'partner_code',
        'referral_code',
        'company_name',
        'contact_name',
        'email',
        'phone',
        'pan_gstin',
        'address',
        'city',
        'state',
        'country',
        'website_url',
        'status',
        'verification_status',
        'verified_by',
        'verified_at',
        'can_request_customer_login',
        'commission_type',
        'commission_rate',
        'commission_calculation_basis',
        'commission_notes',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'can_request_customer_login' => 'boolean',
        'verified_at' => 'datetime',
        'commission_rate' => 'decimal:2',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'PRT-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public static function generateReferralCode(?string $partnerCode = null): string
    {
        $code = $partnerCode ?: static::generateCode();
        return 'REF-' . strtoupper(str_replace('-', '', $code));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function businessNotes(): MorphMany
    {
        return $this->morphMany(BusinessNote::class, 'noteable')->latest();
    }

    public function businessDocuments(): MorphMany
    {
        return $this->morphMany(BusinessDocument::class, 'documentable')->latest();
    }

    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'partner_customer', 'partner_id', 'customer_id')
            ->withPivot(['id', 'relationship_type', 'notes', 'is_active', 'assigned_by', 'assigned_at', 'revoked_at'])
            ->withTimestamps();
    }

    public function activeCustomers(): BelongsToMany
    {
        return $this->customers()->wherePivot('is_active', true);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'partner_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(PartnerCommission::class, 'partner_id')->latest('id');
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(PartnerPayout::class, 'partner_id')->latest('payout_date');
    }
}

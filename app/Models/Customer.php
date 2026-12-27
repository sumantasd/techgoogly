<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_code',
        'user_id',
        'assigned_staff_id',
        'lead_id',
        'company_name',
        'industry',
        'contact_name',
        'email',
        'phone',
        'alternate_phone',
        'gstin',
        'billing_address',
        'city',
        'state',
        'country',
        'notes',
        'login_status',
        'login_requested_by_partner',
        'status',
        'lifecycle_stage',
        'approval_status',
        'approved_by',
        'approved_at',
        'created_by_user_id',
    ];

    protected $casts = [
        'login_requested_by_partner' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'CUST-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    public function businessNotes(): MorphMany
    {
        return $this->morphMany(BusinessNote::class, 'noteable')->latest();
    }

    public function businessDocuments(): MorphMany
    {
        return $this->morphMany(BusinessDocument::class, 'documentable')->latest();
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(ChannelPartner::class, 'partner_customer', 'customer_id', 'partner_id')
            ->withPivot(['id', 'relationship_type', 'notes', 'is_active', 'assigned_by', 'assigned_at', 'revoked_at'])
            ->withTimestamps();
    }

    public function activePartners(): BelongsToMany
    {
        return $this->partners()->wherePivot('is_active', true);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function hostingServices(): HasMany
    {
        return $this->hasMany(HostingService::class);
    }

    public function apiIntegrations(): HasMany
    {
        return $this->hasMany(ApiIntegration::class);
    }

    public function maintenanceContracts(): HasMany
    {
        return $this->hasMany(MaintenanceContract::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function serviceRenewals(): HasMany
    {
        return $this->hasMany(ServiceRenewal::class);
    }

    public function kycProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CustomerKycProfile::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class)->latest('id');
    }

    public function isAssignedToPartner(int $channelPartnerId): bool
    {
        return $this->activePartners()->where('channel_partners.id', $channelPartnerId)->exists();
    }
}

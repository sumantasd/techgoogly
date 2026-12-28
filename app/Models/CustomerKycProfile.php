<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerKycProfile extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'not_submitted' => 'Not Submitted',
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'under_review' => 'Under Review',
        'more_info_required' => 'More Information Required',
        'verified' => 'Verified',
        'rejected' => 'Rejected',
    ];

    public const IDENTITY_PROOF_TYPES = [
        'pan_card' => 'PAN Card',
        'passport' => 'Passport',
        'aadhaar' => 'Aadhaar Card (Masked)',
        'driving_license' => 'Driving License',
        'voter_id' => 'Voter ID',
    ];

    protected $fillable = [
        'customer_id',
        'partner_id',
        'kyc_type',
        'status',
        'assigned_reviewer_id',
        'full_legal_name',
        'date_of_birth',
        'contact_email',
        'mobile_number',
        'residential_address',
        'pan_number',
        'pan_masked',
        'identity_proof_type',
        'business_name',
        'business_type',
        'registration_number',
        'gstin',
        'business_email',
        'business_phone',
        'registered_office_address',
        'authorized_rep_name',
        'authorized_rep_designation',
        'authorized_rep_contact',
        'review_notes',
        'rejection_reason',
        'info_request_message',
        'internal_notes',
        'customer_response',
        'submitted_at',
        'reviewed_at',
        'verified_at',
        'verified_by',
        'reverification_required',
    ];

    protected $hidden = [
        'pan_number',
        'internal_notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'pan_number' => 'encrypted',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'verified_at' => 'datetime',
        'reverification_required' => 'boolean',
    ];

    public static function maskPan(?string $pan): ?string
    {
        $clean = strtoupper(trim((string) $pan));
        if ($clean === '') {
            return null;
        }
        $len = strlen($clean);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }
        return substr($clean, 0, 2) . str_repeat('*', max(2, $len - 4)) . substr($clean, -2);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(ChannelPartner::class, 'partner_id');
    }

    public function assignedReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_reviewer_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CustomerKycDocument::class, 'kyc_profile_id')->latest('id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(CustomerKycHistory::class, 'kyc_profile_id')->latest('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function canCustomerEdit(): bool
    {
        return in_array($this->status, ['not_submitted', 'draft', 'more_info_required', 'rejected'], true);
    }
}

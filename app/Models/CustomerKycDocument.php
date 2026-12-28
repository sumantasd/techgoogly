<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerKycDocument extends Model
{
    public const TYPES = [
        'identity_proof' => 'Identity Proof Document',
        'address_proof' => 'Address Proof Document',
        'pan_document' => 'PAN Document',
        'company_registration' => 'Company Registration Document',
        'gst_certificate' => 'GST Certificate',
        'supporting' => 'Additional Supporting Document',
    ];

    protected $fillable = [
        'kyc_profile_id',
        'customer_id',
        'partner_id',
        'document_type',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'status',
        'review_note',
        'uploaded_by',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(CustomerKycProfile::class, 'kyc_profile_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(ChannelPartner::class, 'partner_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->document_type] ?? ucwords(str_replace('_', ' ', (string) $this->document_type));
    }
}

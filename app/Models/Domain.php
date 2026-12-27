<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Domain extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'project_id',
        'domain_name',
        'registrar',
        'registered_at',
        'expiry_date',
        'auto_renew',
        'billing_cycle',
        'renewal_price',
        'currency',
        'nameservers',
        'dns_notes',
        'reminders_enabled',
        'recipient_emails',
        'status',
        'created_by',
    ];

    protected $casts = [
        'registered_at' => 'date',
        'expiry_date' => 'date',
        'auto_renew' => 'boolean',
        'renewal_price' => 'decimal:2',
        'nameservers' => 'array',
        'reminders_enabled' => 'boolean',
        'recipient_emails' => 'array',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function renewals(): MorphMany
    {
        return $this->morphMany(ServiceRenewal::class, 'renewable');
    }

    public function invoices(): MorphMany
    {
        return $this->morphMany(Invoice::class, 'billable')->latest('id');
    }

    public function businessNotes(): MorphMany
    {
        return $this->morphMany(BusinessNote::class, 'noteable')->latest();
    }

    public function businessDocuments(): MorphMany
    {
        return $this->morphMany(BusinessDocument::class, 'documentable')->latest();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HostingService extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'project_id',
        'service_name',
        'service_category',
        'provider',
        'server_type',
        'server_ip',
        'control_panel_url',
        'plan_name',
        'billing_cycle',
        'renewal_price',
        'currency',
        'start_date',
        'expiry_date',
        'ssl_expiry_date',
        'auto_renew',
        'reminders_enabled',
        'recipient_emails',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expiry_date' => 'date',
        'ssl_expiry_date' => 'date',
        'renewal_price' => 'decimal:2',
        'auto_renew' => 'boolean',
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

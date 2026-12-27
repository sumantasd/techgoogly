<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceContract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'project_id',
        'contract_code',
        'title',
        'scope_summary',
        'sla_response_hours',
        'billing_cycle',
        'contract_amount',
        'currency',
        'start_date',
        'end_date',
        'next_billing_date',
        'auto_renew',
        'auto_generate_invoice',
        'reminders_enabled',
        'recipient_emails',
        'status',
        'created_by',
    ];

    protected $casts = [
        'sla_response_hours' => 'integer',
        'contract_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'next_billing_date' => 'date',
        'auto_renew' => 'boolean',
        'auto_generate_invoice' => 'boolean',
        'reminders_enabled' => 'boolean',
        'recipient_emails' => 'array',
    ];

    public static function generateCode(string $prefix = 'AMC'): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return $prefix . '-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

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

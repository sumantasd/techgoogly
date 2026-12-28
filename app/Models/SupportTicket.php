<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends Model
{
    use SoftDeletes;

    public const CATEGORIES = [
        'general_support' => 'General Support',
        'website_issue' => 'Website Issue',
        'mobile_app_issue' => 'Mobile App Issue',
        'development_request' => 'Development Request',
        'payment_invoice' => 'Payment & Invoice',
        'domain_hosting' => 'Domain & Hosting',
        'api_integration' => 'API & Integration',
        'maintenance_amc' => 'Maintenance & AMC',
        'technical_bug' => 'Technical Bug',
        'other' => 'Other',
    ];

    public const PRIORITIES = [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    public const STATUSES = [
        'open' => 'Open',
        'assigned' => 'Assigned',
        'in_progress' => 'In Progress',
        'waiting_for_customer' => 'Waiting for Customer',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'ticket_number',
        'customer_id',
        'partner_id',
        'created_by_user_id',
        'assigned_to_user_id',
        'project_id',
        'invoice_id',
        'service_type',
        'service_id',
        'subject',
        'category',
        'priority',
        'status',
        'description',
        'first_response_at',
        'last_response_at',
        'resolved_at',
        'closed_at',
        'customer_unread',
        'staff_unread',
    ];

    protected $casts = [
        'first_response_at' => 'datetime',
        'last_response_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
        'customer_unread' => 'boolean',
        'staff_unread' => 'boolean',
    ];

    public static function generateNumber(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'TG-TKT-' . date('Y') . '-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(ChannelPartner::class, 'partner_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class, 'ticket_id')->orderBy('id');
    }

    public function publicMessages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class, 'ticket_id')
            ->where('is_internal_note', false)
            ->orderBy('id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(SupportTicketAttachment::class, 'ticket_id')->orderBy('id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(SupportTicketHistory::class, 'ticket_id')->latest('id');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucwords(str_replace('_', ' ', (string) $this->category));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucwords(str_replace('_', ' ', (string) $this->status));
    }
}

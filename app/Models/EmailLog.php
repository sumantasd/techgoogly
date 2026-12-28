<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailLog extends Model
{
    protected $fillable = [
        'idempotency_key',
        'event_key',
        'email_template_id',
        'recipient_email',
        'recipient_name',
        'cc_emails',
        'bcc_emails',
        'subject',
        'html_body',
        'text_body',
        'encrypted_credential_payload',
        'status',
        'attempts',
        'provider',
        'provider_request_id',
        'provider_http_status',
        'provider_response',
        'error_message',
        'related_type',
        'related_id',
        'sent_by_user_id',
        'queued_at',
        'accepted_at',
        'failed_at',
    ];

    protected $hidden = [
        'encrypted_credential_payload',
    ];

    protected $casts = [
        'cc_emails' => 'array',
        'bcc_emails' => 'array',
        'provider_response' => 'array',
        'encrypted_credential_payload' => 'encrypted:array',
        'attempts' => 'integer',
        'provider_http_status' => 'integer',
        'queued_at' => 'datetime',
        'accepted_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(EmailTemplate::class, 'email_template_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by_user_id');
    }
}

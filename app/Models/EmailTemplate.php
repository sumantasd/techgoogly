<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'event_key',
        'name',
        'category',
        'subject',
        'html_body',
        'text_body',
        'recipient_role',
        'cc_emails',
        'bcc_emails',
        'available_variables',
        'is_active',
    ];

    protected $casts = [
        'cc_emails' => 'array',
        'bcc_emails' => 'array',
        'available_variables' => 'array',
        'is_active' => 'boolean',
    ];
}

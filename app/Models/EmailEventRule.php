<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailEventRule extends Model
{
    protected $fillable = [
        'event_key',
        'label',
        'category',
        'is_enabled',
        'is_implemented',
        'notify_customer',
        'notify_partner',
        'notify_admin',
        'custom_admin_email',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_implemented' => 'boolean',
        'notify_customer' => 'boolean',
        'notify_partner' => 'boolean',
        'notify_admin' => 'boolean',
    ];
}

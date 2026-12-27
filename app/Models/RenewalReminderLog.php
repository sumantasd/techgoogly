<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenewalReminderLog extends Model
{
    protected $fillable = [
        'service_renewal_id',
        'customer_id',
        'email_log_id',
        'stage_key',
        'idempotency_key',
        'scheduled_for_date',
        'sent_to_email',
        'status',
    ];

    protected $casts = [
        'scheduled_for_date' => 'date',
    ];

    public function serviceRenewal(): BelongsTo
    {
        return $this->belongsTo(ServiceRenewal::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function emailLog(): BelongsTo
    {
        return $this->belongsTo(EmailLog::class);
    }
}

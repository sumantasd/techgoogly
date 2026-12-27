<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerKycHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'kyc_profile_id',
        'previous_status',
        'new_status',
        'actor_user_id',
        'actor_role',
        'review_notes',
        'customer_response',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(CustomerKycProfile::class, 'kyc_profile_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}

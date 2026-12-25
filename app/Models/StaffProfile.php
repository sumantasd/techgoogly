<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_code',
        'department',
        'designation',
        'joining_date',
        'employment_status',
        'work_email',
        'phone',
        'emergency_contact',
        'reporting_to_user_id',
        'responsibilities',
        'notes',
    ];

    protected $casts = [
        'joining_date' => 'date',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'EMP-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reportingTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporting_to_user_id');
    }

    public function assignedCustomers(): HasMany
    {
        return $this->hasMany(Customer::class, 'assigned_staff_id', 'user_id');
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_code',
        'customer_id',
        'quotation_id',
        'partner_id',
        'partner_commission_enabled',
        'commission_type',
        'commission_rate',
        'commission_calculation_basis',
        'commission_notes',
        'service_id',
        'project_manager_id',
        'title',
        'project_type',
        'category',
        'description',
        'requirements',
        'status',
        'progress_percent',
        'start_date',
        'target_end_date',
        'completed_at',
        'budget',
        'currency',
        'created_by',
    ];

    protected $casts = [
        'progress_percent' => 'integer',
        'start_date' => 'date',
        'target_end_date' => 'date',
        'completed_at' => 'datetime',
        'budget' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'partner_commission_enabled' => 'boolean',
    ];

    public static function generateCode(): string
    {
        $next = ((int) static::withTrashed()->max('id')) + 1;
        return 'PRJ-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(ChannelPartner::class, 'partner_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ProjectAssignment::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(ProjectMilestone::class)->orderBy('sort_order')->orderBy('due_date');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class)->orderBy('sort_order')->orderBy('id');
    }

    public function businessNotes(): MorphMany
    {
        return $this->morphMany(BusinessNote::class, 'noteable')->latest();
    }

    public function businessDocuments(): MorphMany
    {
        return $this->morphMany(BusinessDocument::class, 'documentable')->latest();
    }

    public function isAccessibleByStaff(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ((int) $this->project_manager_id === (int) $user->id || (int) $this->created_by === (int) $user->id) {
            return true;
        }

        if ($this->assignments()->where('user_id', $user->id)->where('is_active', true)->exists()) {
            return true;
        }

        return $this->tasks()->where('assigned_to_user_id', $user->id)->exists();
    }

    public function isDelayed(): bool
    {
        return $this->target_end_date !== null
            && $this->status !== 'completed'
            && $this->status !== 'cancelled'
            && $this->target_end_date->isPast();
    }

    public function isAccessibleByPartner(ChannelPartner $partner): bool
    {
        if ((int) $this->partner_id === (int) $partner->id) {
            return true;
        }

        if ($this->assignments()->where('partner_id', $partner->id)->where('is_active', true)->exists()) {
            return true;
        }

        return $this->customer !== null && $this->customer->isAssignedToPartner($partner->id);
    }

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function hostingServices(): HasMany
    {
        return $this->hasMany(HostingService::class);
    }

    public function apiIntegrations(): HasMany
    {
        return $this->hasMany(ApiIntegration::class);
    }

    public function maintenanceContracts(): HasMany
    {
        return $this->hasMany(MaintenanceContract::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function serviceRenewals(): HasMany
    {
        return $this->hasMany(ServiceRenewal::class);
    }
}

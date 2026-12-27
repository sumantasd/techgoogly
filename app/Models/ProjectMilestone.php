<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'deliverables',
        'due_date',
        'completion_percent',
        'billing_type',
        'billing_percentage',
        'billing_amount',
        'payment_status',
        'invoice_id',
        'paid_at',
        'status',
        'is_client_visible',
        'sort_order',
        'completed_at',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completion_percent' => 'integer',
        'billing_percentage' => 'decimal:2',
        'billing_amount' => 'decimal:2',
        'is_client_visible' => 'boolean',
        'paid_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class, 'milestone_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}

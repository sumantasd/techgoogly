<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'project_id',
        'contract_number',
        'title',
        'contract_type',
        'effective_date',
        'expiry_date',
        'contract_value',
        'currency',
        'signed_by_client_at',
        'signed_by_company_at',
        'document_path',
        'media_id',
        'notes',
        'status',
        'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'expiry_date' => 'date',
        'contract_value' => 'decimal:2',
        'signed_by_client_at' => 'datetime',
        'signed_by_company_at' => 'datetime',
    ];

    public static function generateNumber(string $prefix = 'CTR'): string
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

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function businessDocuments(): MorphMany
    {
        return $this->morphMany(BusinessDocument::class, 'documentable')->latest();
    }
}

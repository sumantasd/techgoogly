<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'title',
        'content',
        'entity_ids',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'content' => 'array',
        'entity_ids' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Helper to safely retrieve content fields with fallbacks
     */
    public function getField(string $key, mixed $default = null): mixed
    {
        return $this->content[$key] ?? $default;
    }
}

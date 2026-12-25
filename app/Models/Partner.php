<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'relationship_type',
        'description',
        'logo_path',
        'badge_path',
        'website_url',
        'sort_order',
        'is_active',
        'is_verified',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (empty($this->logo_path)) {
            return null;
        }
        if (str_starts_with($this->logo_path, 'http')) {
            return $this->logo_path;
        }
        $clean = ltrim($this->logo_path, '/');
        return file_exists(public_path('storage/' . $clean)) ? asset('storage/' . $clean) : null;
    }

    public function getBadgeUrlAttribute(): ?string
    {
        if (empty($this->badge_path)) {
            return null;
        }
        if (str_starts_with($this->badge_path, 'http')) {
            return $this->badge_path;
        }
        $clean = ltrim($this->badge_path, '/');
        return file_exists(public_path('storage/' . $clean)) ? asset('storage/' . $clean) : null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'designation',
        'bio',
        'photo_path',
        'linkedin_url',
        'facebook_url',
        'instagram_url',
        'x_url',
        'social_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (empty($this->photo_path)) {
            return null;
        }
        if (str_starts_with($this->photo_path, 'http')) {
            return $this->photo_path;
        }
        $clean = ltrim($this->photo_path, '/');
        if (!file_exists(public_path('storage/' . $clean))) {
            return null;
        }
        return asset('storage/' . $clean);
    }
}

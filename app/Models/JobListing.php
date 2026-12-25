<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'department',
        'employment_type',
        'work_location',
        'description',
        'responsibilities',
        'required_skills',
        'experience_requirements',
        'application_deadline',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'application_deadline' => 'date',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}

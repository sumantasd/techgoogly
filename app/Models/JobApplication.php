<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_listing_id',
        'name',
        'email',
        'phone',
        'linkedin_url',
        'portfolio_url',
        'cover_note',
        'resume_path',
        'status',
    ];

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }
}

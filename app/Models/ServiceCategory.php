<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'icon', 'sort_order', 'status',
    ];

    public function services()
    {
        return $this->hasMany(Service::class, 'category_id')->orderBy('sort_order', 'asc');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $table = 'properties';

    protected $fillable = [
        'title',
        'description', 
        'type',
        'status',
        'price',
        'bedrooms',
        'bathrooms',
        'toilets',
        'area_sqft',
        'floor_number',
        'address',
        'city',
        'availability',
        'images',
        'features',
        'approved_status'
    ];

    protected $casts = [
        'images' => 'array',
        'features' => 'array',
    ];

    
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class NewLaunch extends Model
{
    use HasFactory;
    protected $table = 'new_launches';

    protected $fillable = [
        'title','city','location','price',
        'configuration','images','builder','url','status'
    ];

    protected $casts = [
        'images' => 'array',
    ];
}

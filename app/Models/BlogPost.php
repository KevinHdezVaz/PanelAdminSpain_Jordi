<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'date',
        'category',
    ];

    // Se usa casts en lugar de $dates para versiones modernas de Laravel
    protected $casts = [
        'date' => 'date',
    ];
}
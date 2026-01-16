<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'days',
        'nights',
        'price',
        'description',
        'highlights', // será JSON
        'image',
        'pdf',
    ];

    protected $casts = [
        'highlights' => 'array',
    ];
}
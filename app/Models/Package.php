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
        'base_price',
        'extra_day_price',
 
        'brief_description',
        'highlights',
        'image',
        'pdf',
        'bike_basic_pdf',
        'bike_premium_pdf',
        'helmet_pdf',
        'is_popular',
    ];

    protected $casts = [
        'highlights' => 'array',
        'is_popular' => 'boolean',
    ];
}
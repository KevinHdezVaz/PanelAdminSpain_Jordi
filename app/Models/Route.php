<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'distance',
        'elevation',
        'duration',
        'difficulty',
        'description',
        'image',
        'pdf',
        'strava_link',
        'wikiloc_link',
    ];
}
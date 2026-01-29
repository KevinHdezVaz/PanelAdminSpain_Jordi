<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\RouteMedia;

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

        // Nuevos campos JSON
        'tagline',
        'highlights',
        'tips',
        'quick_info',
        'download_pack_features',
    ];

    protected $casts = [
        'highlights'             => 'array',
        'tips'                   => 'array',
        'quick_info'             => 'array',
        'download_pack_features' => 'array',
    ];

    public function media(): HasMany
    {
        return $this->hasMany(RouteMedia::class);
    }

    // Opcional: fallback para tagline
    public function getTaglineAttribute($value)
    {
        return $value ?: 'Una experiencia única en gravel por el corazón del Empordà';
    }
}
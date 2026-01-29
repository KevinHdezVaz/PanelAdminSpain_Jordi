<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id',
        'type',         // 'image' | 'video'
        'url',          // ruta relativa o absoluta
        'thumbnail',    // solo para videos (opcional)
        'order',        // para ordenar la galería
    ];

    protected $casts = [
        'order' => 'integer',
    ];
}
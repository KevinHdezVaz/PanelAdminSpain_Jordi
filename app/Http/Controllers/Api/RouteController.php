<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::select([
            'id', 'name', 'slug', 'distance', 'elevation', 'duration',
            'difficulty', 'description', 'image', 'pdf',
            'strava_link', 'wikiloc_link',
            'tagline',                      // ← nuevo
            'highlights',                   // ← nuevo
            'tips',                         // ← nuevo
            'quick_info',                   // ← nuevo
            'download_pack_features',       // ← nuevo
        ])->orderBy('created_at', 'desc')->get();

        $routes->each(function ($route) {
            $route->image = $route->image ? asset('storage/' . $route->image) : null;
            $route->pdf   = $route->pdf   ? asset('storage/' . $route->pdf)   : null;
        });

        return response()->json($routes);
    }

   public function show($id)
{
    $route = Route::with('media')->findOrFail($id);

    // Transformar URLs
    $route->image = $route->image ? asset('storage/' . $route->image) : null;
    $route->pdf   = $route->pdf   ? asset('storage/' . $route->pdf)   : null;

    // Galería
    $route->gallery = $route->media()
        ->orderBy('order')
        ->get()
        ->map(function ($media) {
            return [
                'type'      => $media->type,
                'url'       => str_starts_with($media->url, 'http')
                    ? $media->url
                    : asset('storage/' . $media->url),
                'thumbnail' => $media->thumbnail
                    ? (str_starts_with($media->thumbnail, 'http')
                        ? $media->thumbnail
                        : asset('storage/' . $media->thumbnail))
                    : null,
            ];
        });

    unset($route->media);

    // Asegúrate que estos campos estén incluidos (no necesitas select aquí)
    return response()->json($route);
}
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Route;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::select([
            'id',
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
            'wikiloc_link'
        ])->get();

        // Añadir URLs completas para imagen y PDF
        $routes->each(function ($route) {
            $route->image = $route->image ? asset('storage/' . $route->image) : null;
            $route->pdf = $route->pdf ? asset('storage/' . $route->pdf) : null;
        });

        return response()->json($routes);
    }
}
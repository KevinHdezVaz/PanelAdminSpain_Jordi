<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::select([
            'id',
            'name',
            'days',
            'nights',
            'price',
            'description',
            'highlights',
            'image',
            'pdf'
        ])->get();

        // Laravel ya convierte 'highlights' a array si usas cast 'array' en el modelo
        // Solo añadimos las URLs completas de imagen y PDF
        $packages->each(function ($package) {
            // Si por algún motivo highlights es string (datos viejos), lo convertimos
            if (is_string($package->highlights)) {
                $package->highlights = json_decode($package->highlights, true) ?: [];
            } elseif (!is_array($package->highlights)) {
                $package->highlights = [];
            }

            $package->image = $package->image ? asset('storage/' . $package->image) : null;
            $package->pdf = $package->pdf ? asset('storage/' . $package->pdf) : null;
        });

        return response()->json($packages);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        try {
            $packages = Package::select([
                'id',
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
            ])->get();

            $packages->transform(function ($package) {
                // Highlights: fuerza array válido
                $package->highlights = is_string($package->highlights)
                    ? json_decode($package->highlights, true) ?? []
                    : ($package->highlights ?? []);

                // URLs completas (null si no hay archivo)
                $package->image = $package->image ? asset('storage/' . $package->image) : null;
                $package->pdf = $package->pdf ? asset('storage/' . $package->pdf) : null;   
                $package->bike_basic_pdf = $package->bike_basic_pdf ? asset('storage/' . $package->bike_basic_pdf) : null;
                $package->bike_premium_pdf = $package->bike_premium_pdf ? asset('storage/' . $package->bike_premium_pdf) : null;
                $package->helmet_pdf = $package->helmet_pdf ? asset('storage/' . $package->helmet_pdf) : null;

                return $package;
            });

            return response()->json($packages);
        } catch (\Exception $e) {
            \Log::error('Error en Api/PackageController@index: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno al cargar paquetes'], 500);
        }
    }
}
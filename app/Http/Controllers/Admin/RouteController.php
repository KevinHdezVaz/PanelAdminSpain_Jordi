<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RouteController extends Controller
{
public function index()
{
    // Cambia .get() por .paginate()
    $routes = Route::orderBy('created_at', 'desc')->paginate(10);  // ← Aquí está el cambio

    // Opcional: puedes pasar 15, 20, etc. o incluso hacerla configurable
    // $routes = Route::orderBy('created_at', 'desc')->paginate(15);

    return view('admin.routes.index', compact('routes'));
}
    public function create()
    {
        return view('admin.routes.create');
    }

 
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:routes,slug',
            'distance' => 'nullable|string|max:50',
            'elevation' => 'nullable|string|max:50',
            'duration' => 'nullable|string|max:100',
            'difficulty' => 'required|in:Fácil,Media,Difícil',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000',
            'strava_link' => 'nullable|url',
            'wikiloc_link' => 'nullable|url',
        ]);

        // Generar slug automático si no se proporciona
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('routes/images', 'public');
        }

        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('routes/pdfs', 'public');
        }

        Route::create($data);

        return redirect()->route('admin.routes.index')->with('success', 'Ruta creada correctamente');
    }

    public function edit($id)
    {
        $route = Route::findOrFail($id);
        return view('admin.routes.edit', compact('route'));
    }

    public function update(Request $request, $id)
    {
        $route = Route::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:routes,slug,' . $id,
            'distance' => 'nullable|string|max:50',
            'elevation' => 'nullable|string|max:50',
            'duration' => 'nullable|string|max:100',
            'difficulty' => 'required|in:Fácil,Media,Difícil',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000',
            'strava_link' => 'nullable|url',
            'wikiloc_link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            // Borrar imagen antigua
            if ($route->image) {
                Storage::disk('public')->delete($route->image);
            }
            $data['image'] = $request->file('image')->store('routes/images', 'public');
        }

        if ($request->hasFile('pdf')) {
            if ($route->pdf) {
                Storage::disk('public')->delete($route->pdf);
            }
            $data['pdf'] = $request->file('pdf')->store('routes/pdfs', 'public');
        }

        $route->update($data);

        return redirect()->route('admin.routes.index')->with('success', 'Ruta actualizada correctamente');
    }

    public function destroy($id)
    {
        $route = Route::findOrFail($id);

        // Borrar archivos
        if ($route->image) Storage::disk('public')->delete($route->image);
        if ($route->pdf) Storage::disk('public')->delete($route->pdf);

        $route->delete();

        return redirect()->route('admin.routes.index')->with('success', 'Ruta eliminada correctamente');
    }

    public function destroyImage($id)
    {
        $route = Route::findOrFail($id);
        if ($route->image) {
            Storage::disk('public')->delete($route->image);
            $route->update(['image' => null]);
        }
        return back()->with('success', 'Imagen eliminada correctamente');
    }
}
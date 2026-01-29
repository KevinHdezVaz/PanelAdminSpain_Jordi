<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\RouteMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        return view('admin.routes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|unique:routes,slug',
            'distance'    => 'nullable|string|max:50',
            'elevation'   => 'nullable|string|max:50',
            'duration'    => 'nullable|string|max:100',
            'difficulty'  => 'required|in:Fácil,Media,Difícil',
            'description' => 'nullable|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'pdf'   => 'nullable|mimes:pdf|max:10240',

            'strava_link'  => 'nullable|url|max:500',
            'wikiloc_link' => 'nullable|url|max:500',

            'tagline' => 'nullable|string|max:255',

            'highlights_json' => 'nullable|string',
            'tips_json'       => 'nullable|string',

            'download_pack_features_text' => 'nullable|string',

            // Quick info
            'quick_type'        => 'nullable|string|max:100',
            'quick_region'      => 'nullable|string|max:100',
            'quick_superficie'  => 'nullable|string|max:100',
            'quick_epoca'       => 'nullable|string|max:100',

            // Galería
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'gallery_videos.*' => 'nullable|url|max:500',
        ]);

        // Slug automático
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        // Imagen principal
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('routes/images', 'public');
        }

        // PDF
        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')
                ->store('routes/pdfs', 'public');
        }

        // Procesar JSON
        $this->processContentFields($data, $request);

        $route = Route::create($data);

        // Galería imágenes
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $file) {
                if ($file->isValid()) {
                    $path = $file->store('routes/gallery', 'public');

                    $route->media()->create([
                        'type'  => 'image',
                        'url'   => $path,
                        'order' => $index,
                    ]);
                }
            }
        }

        // Galería videos
        if ($request->filled('gallery_videos')) {
            $videos = array_filter(
                $request->input('gallery_videos'),
                fn ($url) => filter_var($url, FILTER_VALIDATE_URL)
            );

            foreach ($videos as $index => $url) {
                $route->media()->create([
                    'type'      => 'video',
                    'url'       => $url,
                    'thumbnail' => $this->extractThumbnailFromUrl($url),
                    'order'     => $index,
                ]);
            }
        }

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Ruta creada correctamente.');
    }

    public function edit($id)
    {
        $route = Route::with('media')->findOrFail($id);

        return view('admin.routes.edit', compact('route'));
    }

    public function update(Request $request, $id)
    {
        $route = Route::findOrFail($id);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|unique:routes,slug,' . $id,
            'distance'    => 'nullable|string|max:50',
            'elevation'   => 'nullable|string|max:50',
            'duration'    => 'nullable|string|max:100',
            'difficulty'  => 'required|in:Fácil,Media,Difícil',
            'description' => 'nullable|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'pdf'   => 'nullable|mimes:pdf|max:10240',

            'strava_link'  => 'nullable|url|max:500',
            'wikiloc_link' => 'nullable|url|max:500',

            'tagline' => 'nullable|string|max:255',

            'highlights_json' => 'nullable|string',
            'tips_json'       => 'nullable|string',

            'download_pack_features_text' => 'nullable|string',

            'quick_type'       => 'nullable|string|max:100',
            'quick_region'     => 'nullable|string|max:100',
            'quick_superficie' => 'nullable|string|max:100',
            'quick_epoca'      => 'nullable|string|max:100',

            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'gallery_videos.*' => 'nullable|url|max:500',
        ]);

        // Imagen nueva
        if ($request->hasFile('image')) {
            if ($route->image) {
                Storage::disk('public')->delete($route->image);
            }

            $data['image'] = $request->file('image')
                ->store('routes/images', 'public');
        }

        // PDF nuevo
        if ($request->hasFile('pdf')) {
            if ($route->pdf) {
                Storage::disk('public')->delete($route->pdf);
            }

            $data['pdf'] = $request->file('pdf')
                ->store('routes/pdfs', 'public');
        }

        $this->processContentFields($data, $request);

        $route->update($data);

        // Nuevas imágenes
        if ($request->hasFile('gallery_images')) {
            $baseOrder = $route->media()->max('order') ?? 0;

            foreach ($request->file('gallery_images') as $index => $file) {
                if ($file->isValid()) {
                    $path = $file->store('routes/gallery', 'public');

                    $route->media()->create([
                        'type'  => 'image',
                        'url'   => $path,
                        'order' => $baseOrder + $index + 1,
                    ]);
                }
            }
        }

        // Nuevos videos
        if ($request->filled('gallery_videos')) {
            $baseOrder = $route->media()->max('order') ?? 0;

            foreach ($request->input('gallery_videos') as $index => $url) {
                if (!filter_var($url, FILTER_VALIDATE_URL)) {
                    continue;
                }

                $route->media()->create([
                    'type'      => 'video',
                    'url'       => $url,
                    'thumbnail' => $this->extractThumbnailFromUrl($url),
                    'order'     => $baseOrder + $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Ruta actualizada correctamente.');
    }

    /**
     * Procesa campos de texto y los convierte a JSON
     */
  /**
 * Procesa campos de texto y los convierte a JSON
 */
private function processContentFields(&$data, Request $request)
{
    // Highlights
    if ($request->filled('highlights_json')) {
        $jsonString = $request->input('highlights_json');
        // Limpiamos posibles comillas externas accidentales
        $jsonString = trim($jsonString, '"');

        $decoded = json_decode($jsonString, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $data['highlights'] = $decoded;  // ← array directo (mejor)
            // Alternativa: $data['highlights'] = json_encode($decoded); // si prefieres string
        } else {
            $data['highlights'] = null;
            // Opcional: log para depurar
            // \Log::warning("Highlights inválido: " . json_last_error_msg());
        }
    }

    // Tips (mismo enfoque)
    if ($request->filled('tips_json')) {
        $jsonString = $request->input('tips_json');
        $jsonString = trim($jsonString, '"');

        $decoded = json_decode($jsonString, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $data['tips'] = $decoded;
        } else {
            $data['tips'] = null;
        }
    }

    // Quick info - ya construyes array, lo dejamos como array (Laravel lo json_encodea)
    $quick = [];
    if ($request->filled('quick_type')) {
        $quick[] = [
            'icon'  => '🚵',
            'label' => 'Tipo',
            'value' => $request->input('quick_type'),
        ];
    }
    if ($request->filled('quick_region')) {
        $quick[] = [
            'icon'  => '📍',
            'label' => 'Región',
            'value' => $request->input('quick_region'),
        ];
    }
    if ($request->filled('quick_superficie')) {
        $quick[] = [
            'icon'  => '🛤️',
            'label' => 'Superficie',
            'value' => $request->input('quick_superficie'),
        ];
    }
    if ($request->filled('quick_epoca')) {
        $quick[] = [
            'icon'  => '🌤️',
            'label' => 'Época ideal',
            'value' => $request->input('quick_epoca'),
        ];
    }
    $data['quick_info'] = !empty($quick) ? $quick : null;  // ← array directo

    // Download pack features - también como array
    if ($request->filled('download_pack_features_text')) {
        $lines = array_filter(array_map('trim', explode("\n", $request->input('download_pack_features_text'))));
        $data['download_pack_features'] = !empty($lines) ? $lines : null;  // ← array
    }
}
    public function destroy($id)
    {
        $route = Route::findOrFail($id);

        if ($route->image) {
            Storage::disk('public')->delete($route->image);
        }

        if ($route->pdf) {
            Storage::disk('public')->delete($route->pdf);
        }

        foreach ($route->media as $media) {
            if ($media->type === 'image' && !str_starts_with($media->url, 'http')) {
                Storage::disk('public')->delete($media->url);
            }
            $media->delete();
        }

        $route->delete();

        return redirect()
            ->route('admin.routes.index')
            ->with('success', 'Ruta eliminada correctamente.');
    }

    public function destroyImage($id)
    {
        $route = Route::findOrFail($id);

        if ($route->image) {
            Storage::disk('public')->delete($route->image);
            $route->update(['image' => null]);
        }

        return back()->with('success', 'Imagen principal eliminada.');
    }

    public function destroyMedia($routeId, $mediaId)
    {
        $route = Route::findOrFail($routeId);
        $media = $route->media()->findOrFail($mediaId);

        if ($media->type === 'image' && !str_starts_with($media->url, 'http')) {
            Storage::disk('public')->delete($media->url);
        }

        $media->delete();

        return back()->with('success', 'Elemento de galería eliminado correctamente.');
    }

    private function extractThumbnailFromUrl(string $url): ?string
    {
        if (preg_match(
            '/(?:youtube\.com|youtu\.be)\/(?:watch\?v=)?([a-zA-Z0-9_-]{11})/',
            $url,
            $matches
        )) {
            return "https://img.youtube.com/vi/{$matches[1]}/hqdefault.jpg";
        }

        return null;
    }
}

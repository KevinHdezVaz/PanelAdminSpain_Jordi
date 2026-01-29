<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendingStory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PendingStoryController extends Controller
{
    /**
     * Muestra la lista de historias pendientes (o por estado)
     */
    public function index()
    {
        $status = request('status', 'pending');

        $pendingStories = PendingStory::when($status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.pending-stories.index', compact('pendingStories'));
    }

    /**
     * Muestra el detalle de una historia pendiente
     */
    public function show($id)
    {
        $story = PendingStory::findOrFail($id);

        return view('admin.pending-stories.show', compact('story'));
    }

    /**
     * Aprueba la historia: crea un nuevo BlogPost y marca como approved
     */
    public function approve(Request $request, $id)
    {
        $pending = PendingStory::findOrFail($id);

        try {
            $validated = $request->validate([
                'title'    => 'required|string|max:255',
                'slug'     => 'required|string|unique:blog_posts,slug,' . $id, // permite editar si es necesario
                'excerpt'  => 'nullable|string|max:500',
                'content'  => 'nullable|string',  // ← Cambiado a nullable
                'category' => 'required|string|max:100',
                'date'     => 'required|date',
                'author'   => 'nullable|string|max:100',
                'admin_notes' => 'nullable|string|max:1000',
            ]);

            // Usar content original si no se envía
            $content = $validated['content'] ?? $pending->content;
            if (empty($content)) {
                throw new \Exception('No hay contenido disponible para publicar.');
            }

            // Generar excerpt si no se envió
            $excerpt = $validated['excerpt'] ?? substr(strip_tags($content), 0, 250) . '...';

            // Crear el post real
            $blogPost = BlogPost::create([
                'title'    => $validated['title'],
                'slug'     => $validated['slug'],
                'excerpt'  => $excerpt,
                'content'  => $content,
                'category' => $validated['category'],
                'date'     => $validated['date'],
                'image'    => $pending->image_path,
            ]);

            // Mover imagen si existe
            if ($pending->image_path) {
                $newPath = str_replace('pending-stories/', 'blog/', $pending->image_path);
                Storage::disk('public')->move($pending->image_path, $newPath);
                $blogPost->update(['image' => $newPath]);
            }

            // Marcar como aprobada
            $pending->update([
                'status' => 'approved',
                'admin_notes' => $validated['admin_notes'] ?? $pending->admin_notes,
            ]);

            Log::info('Historia aprobada y publicada', [
                'pending_id' => $pending->id,
                'blog_post_id' => $blogPost->id,
            ]);

            return redirect()->route('admin.pending-stories.index')
                ->with('success', 'Historia aprobada y publicada en el blog.');
        } catch (ValidationException $e) {
            Log::warning('Validación falló en approve', $e->errors());

            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Por favor corrige los errores en el formulario.');
        } catch (\Exception $e) {
            Log::error('Error grave en approve', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Error interno al aprobar la historia: ' . $e->getMessage());
        }
    }

    /**
     * Rechaza la historia
     */
    public function reject(Request $request, $id)
    {
        $pending = PendingStory::findOrFail($id);

        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $pending->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes'),
        ]);

        Log::info('Historia rechazada', ['id' => $pending->id]);

        return redirect()->route('admin.pending-stories.index')
            ->with('success', 'Historia rechazada correctamente.');
    }

    /**
     * Elimina definitivamente una historia pendiente
     */
    public function destroy($id)
    {
        $pending = PendingStory::findOrFail($id);

        if ($pending->image_path) {
            Storage::disk('public')->delete($pending->image_path);
        }

        $pending->delete();

        Log::info('Historia pendiente eliminada', ['id' => $id]);

        return redirect()->route('admin.pending-stories.index')
            ->with('success', 'Historia eliminada permanentemente.');
    }
}
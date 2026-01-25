<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::orderBy('date', 'asc')->paginate(10);
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        Log::info('=== STORE - Iniciando creación de blog post ===');
        Log::info('Request data:', $request->all());

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:blog_posts,slug',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'date' => 'required|date',
            'category' => 'required|string|max:100',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

    // En el controlador, cambia esto:
if ($request->hasFile('image')) {
    $rules['image'] = 'nullable|image|mimes:jpg,jpeg,png,webp'; // SIN max
}
        $post = BlogPost::create($data);
        Log::info('Blog post creado con ID:', ['id' => $post->id]);

        return redirect()->route('admin.blog.index')->with('success', 'Entrada de blog creada correctamente');
    }

    public function edit($id)
    {
        $post = BlogPost::findOrFail($id);
        Log::info('=== EDIT - Editando blog post ===', [
            'id' => $post->id,
            'title' => $post->title,
            'current_image' => $post->image
        ]);
        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        Log::info('=== UPDATE - Iniciando actualización ===');
        Log::info('Post ID:', ['id' => $id]);
        Log::info('Request data:', $request->all());
        Log::info('Tiene archivo imagen:', ['hasFile' => $request->hasFile('image')]);

        $post = BlogPost::findOrFail($id);
        Log::info('Post actual:', [
            'id' => $post->id,
            'current_image' => $post->image
        ]);

        // Validación sin imagen primero
        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:blog_posts,slug,' . $id,
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'date' => 'required|date',
            'category' => 'required|string|max:100',
        ];

        // Solo validar imagen si viene en el request
        if ($request->hasFile('image')) {
            $rules['image'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
        }

        try {
            $data = $request->validate($rules);
            Log::info('Validación exitosa, data:', $data);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Error de validación:', ['errors' => $e->errors()]);
            throw $e;
        }

        // Procesar imagen si existe
        if ($request->hasFile('image')) {
            Log::info('Procesando nueva imagen');
            
            // Eliminar imagen anterior
            if ($post->image) {
                Log::info('Eliminando imagen anterior:', ['path' => $post->image]);
                Storage::disk('public')->delete($post->image);
            }
            
            // Guardar nueva imagen
            $imagePath = $request->file('image')->store('blog', 'public');
            $data['image'] = $imagePath;
            Log::info('Nueva imagen guardada:', ['path' => $imagePath]);
        } else {
            Log::info('No hay nueva imagen, manteniendo actual');
            unset($data['image']);
        }

        Log::info('Data final antes de actualizar:', $data);

        $post->update($data);
        $post->refresh();
        
        Log::info('Post actualizado correctamente:', [
            'id' => $post->id,
            'title' => $post->title,
            'image' => $post->image
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Entrada actualizada correctamente');
    }

    public function destroy($id)
    {
        Log::info('=== DESTROY - Eliminando blog post ===', ['id' => $id]);
        
        $post = BlogPost::findOrFail($id);

        if ($post->image) {
            Log::info('Eliminando imagen:', ['path' => $post->image]);
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();
        Log::info('Post eliminado correctamente');

        return redirect()->route('admin.blog.index')->with('success', 'Entrada eliminada correctamente');
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PendingStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PendingStoryController extends Controller
{
    public function store(Request $request)
    {
        Log::info('Nueva historia enviada por usuario anónimo', $request->all());

        try {
            $validator = Validator::make($request->all(), [
                'title'        => 'nullable|string|max:255',
                'excerpt'      => 'nullable|string|max:500',
                'content'      => 'required|string|min:50',
                'category'     => 'nullable|string|max:100',
                'author_name'  => 'nullable|string|max:100',
                'author_email' => 'nullable|email|max:255',
                'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            if ($validator->fails()) {
                Log::warning('Validación falló en pending-stories', $validator->errors()->toArray());
                return response()->json([
                    'message' => 'Error de validación',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $validated = $validator->validated();
            $data = $validated;

            // Manejo de imagen (opcional)
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $path = $request->file('image')->store('pending-stories', 'public');
                $data['image_path'] = $path;
                Log::info('Imagen subida', ['path' => $path]);
            }

            // Título por defecto si no hay
            $data['title'] = $data['title'] ?? 'Historia enviada el ' . now()->format('d/m/Y');

            // Fuerza el status 'pending' (esto es clave para que aparezca en la lista)
            $data['status'] = 'pending';

            $submission = PendingStory::create($data);

            return response()->json([
                'message' => '¡Gracias! Tu historia ha sido enviada y será revisada pronto. Aparecerá en el blog si es aprobada.',
                'id'      => $submission->id,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error grave en pending-stories store', [
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'message' => 'Error interno al procesar la historia. Intenta de nuevo o contacta soporte.',
                'error'   => $e->getMessage(), // solo para debug, quítalo en prod
            ], 500);
        }
    }
}
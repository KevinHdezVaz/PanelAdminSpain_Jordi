@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            <!-- Card principal con elevación premium -->
            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" 
                 style="background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(139,111,71,0.12);">
                
                <!-- Header -->
                <div class="card-header bg-gradient border-0 py-5 px-5 d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(90deg, #f8f5f2, #f0e9e1);">
                    <h4 class="mb-0 fw-bold text-dark" style="font-size: 1.8rem; letter-spacing: -0.5px;">
                        Editar Ruta: <span style="color: #8B6F47;">{{ $route->name }}</span>
                    </h4>
                    <a href="{{ route('admin.routes.index') }}" 
                       class="btn btn-outline-secondary rounded-pill px-4 fw-medium">
                        <i class="fas fa-arrow-left me-2"></i> Volver al listado
                    </a>
                </div>

                <div class="card-body p-5 p-lg-5">
                    <!-- Errores -->
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-5 d-flex align-items-center" role="alert"
                             style="background: rgba(220,53,69,0.08); color: #dc3545;">
                            <i class="fas fa-exclamation-triangle fa-lg me-3"></i>
                            <div>
                                <strong>¡Atención!</strong> Hay errores en el formulario:
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.routes.update', $route->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <!-- Nombre y Slug -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Nombre de la ruta *</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3"
                                       value="{{ old('name', $route->name) }}" required
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Slug (URL amigable) *</label>
                                <input type="text" name="slug" class="form-control form-control-lg rounded-3"
                                       value="{{ old('slug', $route->slug) }}" required
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <!-- Distancia, Desnivel, Duración -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Distancia (km)</label>
                                <input type="text" name="distance" class="form-control form-control-lg rounded-3"
                                       value="{{ old('distance', $route->distance) }}"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Desnivel (m)</label>
                                <input type="text" name="elevation" class="form-control form-control-lg rounded-3"
                                       value="{{ old('elevation', $route->elevation) }}"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Duración aproximada</label>
                                <input type="text" name="duration" class="form-control form-control-lg rounded-3"
                                       value="{{ old('duration', $route->duration) }}"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <!-- Dificultad -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Dificultad *</label>
                                <select name="difficulty" class="form-select form-select-lg rounded-3" required
                                        style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                        onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    <option value="Fácil" {{ old('difficulty', $route->difficulty) == 'Fácil' ? 'selected' : '' }}>Fácil</option>
                                    <option value="Media" {{ old('difficulty', $route->difficulty) == 'Media' ? 'selected' : '' }}>Media</option>
                                    <option value="Difícil" {{ old('difficulty', $route->difficulty) == 'Difícil' ? 'selected' : '' }}>Difícil</option>
                                </select>
                            </div>

                            <!-- Descripción -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Descripción detallada</label>
                                <textarea name="description" class="form-control rounded-3" rows="6"
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('description', $route->description) }}</textarea>
                            </div>

                            <!-- Archivos: Imagen y PDF -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Imagen actual</label>
                                @if($route->image)
                                    <div class="mt-2 mb-3">
                                        <img src="{{ asset('storage/' . $route->image) }}" 
                                             alt="{{ $route->name }}" 
                                             class="img-fluid rounded-3 shadow-sm" 
                                             style="max-height: 240px; object-fit: cover; border: 3px solid #e0d9cc;">
                                    </div>
                                    <a href="{{ route('admin.routes.destroyImage', $route->id) }}" 
                                       class="btn btn-sm btn-outline-danger rounded-pill px-4"
                                       onclick="return confirm('¿Eliminar la imagen actual?')">
                                        <i class="fas fa-trash-alt me-1"></i> Eliminar imagen
                                    </a>
                                @else
                                    <p class="text-muted mt-2">No hay imagen cargada</p>
                                @endif

                                <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nueva imagen</label>
                                <input type="file" name="image" class="form-control form-control-lg rounded-3" accept="image/*">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">PDF actual (track o guía)</label>
                                @if($route->pdf)
                                    <div class="mt-2 mb-3">
                                        <a href="{{ asset('storage/' . $route->pdf) }}" target="_blank" 
                                           class="btn btn-outline-info rounded-pill px-5 py-2 fw-medium">
                                            <i class="fas fa-file-pdf me-2"></i> Ver PDF actual
                                        </a>
                                    </div>
                                    <!-- Opcional: botón para eliminar PDF si lo necesitas -->
                                @else
                                    <p class="text-muted mt-2">No hay PDF cargado</p>
                                @endif

                                <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nuevo PDF</label>
                                <input type="file" name="pdf" class="form-control form-control-lg rounded-3" accept=".pdf">
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="mt-5 d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.routes.index') }}" 
                               class="btn btn-lg btn-outline-secondary rounded-pill px-5 fw-medium">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="btn btn-lg fw-bold text-white rounded-pill px-5 shadow-sm hover-lift"
                                    style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i> Actualizar Ruta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos adicionales para hover y focus -->
<style>
    .hover-lift:hover {
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 20px 40px rgba(139, 111, 71, 0.25) !important;
    }
</style>
@endsection
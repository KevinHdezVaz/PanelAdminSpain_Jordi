@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            <!-- Card principal premium -->
            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" 
                 style="background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(139,111,71,0.12);">

                <!-- Header -->
                <div class="card-header bg-gradient border-0 py-5 px-5">
                    <h4 class="mb-1 fw-bold text-dark" style="font-size: 1.9rem; letter-spacing: -0.5px;">
                        Crear Nueva Ruta Ciclista
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 1rem;">
                        Completa los detalles para añadir una ruta gravel premium al panel
                    </p>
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

                    <form method="POST" action="{{ route('admin.routes.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <!-- Nombre y Slug -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Nombre de la ruta *</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3"
                                       value="{{ old('name') }}" required placeholder="Ej: Ruta Viñedos del Empordà"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Slug (URL amigable) *</label>
                                <input type="text" name="slug" class="form-control form-control-lg rounded-3"
                                       value="{{ old('slug') }}" required placeholder="Ej: ruta-vinedos-emporda"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                <small class="text-muted mt-1 d-block">Se genera automáticamente desde el nombre si lo dejas vacío</small>
                            </div>

                            <!-- Métricas -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Distancia (km)</label>
                                <input type="text" name="distance" class="form-control form-control-lg rounded-3"
                                       value="{{ old('distance') }}" placeholder="Ej: 68 km"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Desnivel (m)</label>
                                <input type="text" name="elevation" class="form-control form-control-lg rounded-3"
                                       value="{{ old('elevation') }}" placeholder="Ej: +1.450 m"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Duración aproximada</label>
                                <input type="text" name="duration" class="form-control form-control-lg rounded-3"
                                       value="{{ old('duration') }}" placeholder="Ej: 6-8 horas"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <!-- Dificultad + Links -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Dificultad *</label>
                                <select name="difficulty" class="form-select form-select-lg rounded-3" required
                                        style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                        onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    <option value="Fácil" {{ old('difficulty') == 'Fácil' ? 'selected' : '' }}>Fácil</option>
                                    <option value="Media" {{ old('difficulty') == 'Media' ? 'selected' : '' }}>Media</option>
                                    <option value="Difícil" {{ old('difficulty') == 'Difícil' ? 'selected' : '' }}>Difícil</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Link Strava</label>
                                <input type="url" name="strava_link" class="form-control form-control-lg rounded-3"
                                       value="{{ old('strava_link') }}" placeholder="https://www.strava.com/routes/..."
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Link Wikiloc</label>
                                <input type="url" name="wikiloc_link" class="form-control form-control-lg rounded-3"
                                       value="{{ old('wikiloc_link') }}" placeholder="https://es.wikiloc.com/rutas/..."
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <!-- Descripción -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Descripción detallada</label>
                                <textarea name="description" class="form-control rounded-3" rows="6"
                                          placeholder="Describe la ruta: paisajes, puntos de interés, consejos, etc."
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('description') }}</textarea>
                            </div>

                            <!-- Archivos -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Imagen principal</label>
                                <input type="file" name="image" class="form-control form-control-lg rounded-3" accept="image/*" id="imageInput">
                                <small class="text-muted mt-1 d-block">JPG, PNG. Máx 2MB. Recomendado 1200×800 px</small>
                                <div class="mt-3" id="imagePreview" style="display:none;">
                                    <img id="previewImg" class="img-fluid rounded-3 shadow-sm" style="max-height: 220px; object-fit: cover;">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">PDF detallado (track o guía)</label>
                                <input type="file" name="pdf" class="form-control form-control-lg rounded-3" accept=".pdf">
                                <small class="text-muted mt-1 d-block">Máx 10MB. Track GPX/PDF con mapa, altimetría y POIs</small>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="mt-5 d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.routes.index') }}" 
                               class="btn btn-lg btn-outline-secondary rounded-pill px-5 fw-medium">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="btn btn-lg fw-bold text-white rounded-pill px-5 shadow-sm hover-lift"
                                    style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i> Guardar Ruta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Previsualización de imagen en vivo -->
<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                const img = document.getElementById('previewImg');
                img.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<!-- Estilos hover -->
<style>
    .hover-lift:hover {
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 20px 40px rgba(139, 111, 71, 0.25) !important;
    }
</style>
@endsection
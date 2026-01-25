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
                        Nueva Entrada de Blog
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 1rem;">
                        Publica contenido inspirador sobre gravel, experiencias y el Empordà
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

                    <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <!-- Título y Slug -->
                            <div class="col-md-8">
                                <label class="form-label fw-semibold text-dark">Título *</label>
                                <input type="text" name="title" id="titleInput" class="form-control form-control-lg rounded-3"
                                       value="{{ old('title') }}" required placeholder="Ej: Las mejores rutas gravel del Empordà 2025"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Slug *</label>
                                <input type="text" name="slug" id="slugInput" class="form-control form-control-lg rounded-3"
                                       value="{{ old('slug') }}" required placeholder="Ej: mejores-rutas-gravel-emporda"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                <small class="text-muted mt-1 d-block">Se genera automáticamente desde el título</small>
                            </div>

                            <!-- Extracto -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Extracto (resumen en tarjetas y SEO) *</label>
                                <textarea name="excerpt" class="form-control rounded-3" rows="4" required
                                          placeholder="Breve resumen visible en la lista de entradas (máx 160 caracteres)"
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('excerpt') }}</textarea>
                            </div>

                            <!-- Contenido -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Contenido completo *</label>
                                <textarea name="content" class="form-control rounded-3" rows="14" required
                                          placeholder="Escribe aquí el artículo completo. Puedes usar Markdown o HTML simple..."
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('content') }}</textarea>
                                <small class="text-muted mt-1 d-block">Recomendado: 800–2000 palabras para buen SEO</small>
                            </div>

                            <!-- Fecha + Categoría + Imagen -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Fecha de publicación *</label>
                                <input type="date" name="date" class="form-control form-control-lg rounded-3"
                                       value="{{ old('date', now()->format('Y-m-d')) }}" required
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Categoría *</label>
                                <select name="category" class="form-select form-select-lg rounded-3" required
                                        style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                        onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    <option value="Experiencias" {{ old('category') == 'Experiencias' ? 'selected' : '' }}>Experiencias</option>
                                    <option value="Gastronomía" {{ old('category') == 'Gastronomía' ? 'selected' : '' }}>Gastronomía</option>
                                    <option value="Consejos" {{ old('category') == 'Consejos' ? 'selected' : '' }}>Consejos</option>
                                    <option value="Novedades" {{ old('category') == 'Novedades' ? 'selected' : '' }}>Novedades</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Imagen destacada</label>
                                <input type="file" name="image" class="form-control form-control-lg rounded-3" accept="image/*" id="imageInput">
                                <small class="text-muted mt-1 d-block">JPG, PNG, WEBP. Recomendado 1200×800 px. Máx 5MB</small>
                                <div class="mt-3" id="imagePreview" style="display:none;">
                                    <img id="previewImg" class="img-fluid rounded-3 shadow-sm" style="max-height: 240px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="mt-5 d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.blog.index') }}" 
                               class="btn btn-lg btn-outline-secondary rounded-pill px-5 fw-medium">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="btn btn-lg fw-bold text-white rounded-pill px-5 shadow-sm hover-lift"
                                    style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i> Publicar Entrada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Slug automático desde título + Previsualización imagen -->
<script>
    // Slug automático
    document.getElementById('titleInput').addEventListener('input', function() {
        const title = this.value.trim();
        if (title && !document.getElementById('slugInput').value) {
            const slug = title
                .toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Quitar acentos
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            document.getElementById('slugInput').value = slug;
        }
    });

    // Previsualización imagen
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('previewImg').src = e.target.result;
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
@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            <!-- Card principal premium -->
            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" 
                 style="background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(139,111,71,0.12);">

                <!-- Header -->
                <div class="card-header bg-gradient border-0 py-5 px-5 d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(90deg, #f8f5f2, #f0e9e1);">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark" style="font-size: 1.9rem; letter-spacing: -0.5px;">
                            Editar Entrada: <span style="color: #8B6F47;">{{ Str::limit($post->title, 40) }}</span>
                        </h4>
                        <p class="text-muted mb-0" style="font-size: 1rem;">
                            Modifica el contenido de esta publicación del blog Gravel Empordà
                        </p>
                    </div>
                    <a href="{{ route('admin.blog.index') }}" 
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

                    <form method="POST" action="{{ route('admin.blog.update', $post->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <!-- Título y Slug -->
                            <div class="col-md-8">
                                <label class="form-label fw-semibold text-dark">Título *</label>
                                <input type="text" name="title" class="form-control form-control-lg rounded-3 @error('title') is-invalid @enderror"
                                       value="{{ old('title', $post->title) }}" required
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                @error('title')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Slug *</label>
                                <input type="text" name="slug" class="form-control form-control-lg rounded-3 @error('slug') is-invalid @enderror"
                                       value="{{ old('slug', $post->slug) }}" required
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                @error('slug')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted mt-1 d-block">Ej: gravel-emporda-2025</small>
                            </div>

                            <!-- Extracto -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Extracto (resumen visible en lista) *</label>
                                <textarea name="excerpt" class="form-control rounded-3 @error('excerpt') is-invalid @enderror" rows="4" required
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('excerpt', $post->excerpt) }}</textarea>
                                @error('excerpt')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contenido -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Contenido completo *</label>
                                <textarea name="content" class="form-control rounded-3 @error('content') is-invalid @enderror" rows="12" required
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('content', $post->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted mt-1 d-block">Puedes usar Markdown simple o HTML básico</small>
                            </div>

                            <!-- Fecha + Categoría + Imagen -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Fecha de publicación *</label>
                                <input type="date" name="date" class="form-control form-control-lg rounded-3 @error('date') is-invalid @enderror"
                                       value="{{ old('date', $post->date ? $post->date->format('Y-m-d') : '') }}" required
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                @error('date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Categoría *</label>
                                <select name="category" class="form-select form-select-lg rounded-3 @error('category') is-invalid @enderror" required
                                        style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                        onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                        onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    <option value="Experiencias" {{ old('category', $post->category) == 'Experiencias' ? 'selected' : '' }}>Experiencias</option>
                                    <option value="Gastronomía" {{ old('category', $post->category) == 'Gastronomía' ? 'selected' : '' }}>Gastronomía</option>
                                    <option value="Consejos" {{ old('category', $post->category) == 'Consejos' ? 'selected' : '' }}>Consejos</option>
                                    <option value="Novedades" {{ old('category', $post->category) == 'Novedades' ? 'selected' : '' }}>Novedades</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark">Imagen actual</label>
                                @if($post->image)
                                    <div class="mt-2 mb-3">
                                        <img src="{{ asset('storage/' . $post->image) }}" 
                                             alt="{{ $post->title }}" 
                                             class="img-fluid rounded-3 shadow-sm" 
                                             style="max-height: 240px; object-fit: cover; border: 3px solid #e0d9cc;">
                                    </div>
                                @else
                                    <p class="text-muted mt-2">No hay imagen cargada</p>
                                @endif

                                <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nueva imagen</label>
                                <input type="file" name="image" class="form-control form-control-lg rounded-3 @error('image') is-invalid @enderror" accept="image/*" id="imageInput">
                                <small class="text-muted mt-1 d-block">Formatos: JPG, PNG, WEBP. Máx 5MB</small>
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <div class="mt-3" id="imagePreview" style="display:none;">
                                    <img id="previewImg" class="img-fluid rounded-3 shadow-sm" style="max-height: 220px; object-fit: cover;">
                                </div>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="mt-5 d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.blog.index') }}" 
                               class="btn btn-lg btn-outline-secondary rounded-pill px-5 fw-medium">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="btn btn-lg fw-bold text-white rounded-pill px-5 shadow-sm hover-lift"
                                    style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i> Actualizar Entrada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Previsualización en vivo de imagen -->
<script>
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
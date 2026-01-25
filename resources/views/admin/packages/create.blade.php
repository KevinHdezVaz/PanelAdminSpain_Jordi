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
                        Crear Nuevo Paquete Gravel
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 1rem;">
                        Añade un paquete multi-día premium para los amantes del gravel en el Empordà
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

                    <form method="POST" action="{{ route('admin.packages.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <!-- Nombre + Días/Noches -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Nombre del paquete *</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3"
                                       value="{{ old('name') }}" required placeholder="Ej: Gravel Empordà 5 Días"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-dark">Días *</label>
                                <input type="number" name="days" class="form-control form-control-lg rounded-3"
                                       value="{{ old('days') }}" required min="1" placeholder="Ej: 5"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-dark">Noches *</label>
                                <input type="number" name="nights" class="form-control form-control-lg rounded-3"
                                       value="{{ old('nights') }}" required min="1" placeholder="Ej: 4"
                                       style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                       onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                       onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <!-- Precio -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Precio desde *</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text fw-bold" style="background: #f0e9e1; border: 1px solid #d8d2c9;">€</span>
                                    <input type="text" name="price" class="form-control rounded-3"
                                           value="{{ old('price') }}" required placeholder="Ej: 1200.00 o Desde 950"
                                           style="border: 1px solid #d8d2c9; transition: all 0.3s;"
                                           onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                           onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                </div>
                                <small class="text-muted mt-1 d-block">Solo número o texto como "Desde 950" (sin símbolo €)</small>
                            </div>

                            <!-- Descripción -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Descripción detallada</label>
                                <textarea name="description" class="form-control rounded-3" rows="5"
                                          placeholder="Describe el paquete: itinerario, alojamientos, comidas, rutas gravel incluidas..."
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('description') }}</textarea>
                            </div>

                            <!-- Highlights -->
                            <div class="col-12">
                                <label class="form-label fw-semibold text-dark">Lo que incluye (uno por línea) *</label>
                                <textarea name="highlights[]" class="form-control rounded-3" rows="8" required
                                          style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;"
                                          onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'"
                                          onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('highlights') ? implode("\n", old('highlights')) : '' }}</textarea>
                                <small class="text-muted mt-1 d-block">Ejemplo:<br>Alojamiento en hoteles boutique<br>Desayunos y cenas incluidas<br>Rutas gravel guiadas<br>Traslados privados</small>
                            </div>

                            <!-- Archivos -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Imagen principal</label>
                                <input type="file" name="image" class="form-control form-control-lg rounded-3" accept="image/*" id="imageInput">
                                <small class="text-muted mt-1 d-block">JPG, PNG. Recomendado 1200×800 px. Máx 2MB</small>
                                <div class="mt-3" id="imagePreview" style="display:none;">
                                    <img id="previewImg" class="img-fluid rounded-3 shadow-sm" style="max-height: 240px; object-fit: cover;">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">PDF del paquete (itinerario detallado)</label>
                                <input type="file" name="pdf" class="form-control form-control-lg rounded-3" accept=".pdf">
                                <small class="text-muted mt-1 d-block">Máx 10MB. Ideal: itinerario, mapa, altimetría y reservas</small>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="mt-5 d-flex gap-3 justify-content-end">
                            <a href="{{ route('admin.packages.index') }}" 
                               class="btn btn-lg btn-outline-secondary rounded-pill px-5 fw-medium">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="btn btn-lg fw-bold text-white rounded-pill px-5 shadow-sm hover-lift"
                                    style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                                <i class="fas fa-save me-2"></i> Guardar Paquete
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
@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 py-lg-6" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11 col-xxl-10">

            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" style="background: white; border-radius: 28px; box-shadow: 0 25px 70px rgba(139,111,71,0.10);">

                <div class="card-header bg-gradient border-0 py-6 px-5 px-lg-6 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark" style="font-size: 2.1rem; letter-spacing: -0.6px;">
                            Editar Paquete
                        </h4>
                        <p class="text-muted mb-0 fs-5 fw-light">
                            {{ $package->name }}
                        </p>
                    </div>
                    <a href="{{ route('admin.packages.index') }}"
                       class="btn btn-outline-secondary rounded-pill px-5 py-3 fw-medium">
                        <i class="fas fa-arrow-left me-2"></i> Volver al listado
                    </a>
                </div>

                <div class="card-body p-5 p-lg-6 pt-lg-5">

                    @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 mb-6 d-flex align-items-center" role="alert" style="background: rgba(220,53,69,0.08); color: #dc3545;">
                        <i class="fas fa-exclamation-triangle fa-2x me-4"></i>
                        <div>
                            <strong class="fs-5">¡Atención!</strong> Hay errores en el formulario:
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4 g-lg-5">

                            <!-- Sección 1: Datos básicos -->
                            <div class="col-12">
                                <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom border-2 border-earth-beige">
                                    Datos básicos del paquete
                                </h5>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold text-dark fs-5">Nombre del paquete *</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3 py-3" value="{{ old('name', $package->name) }}" required placeholder="Ej: Gravel Empordà 5 Días" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <div class="col-12 mt-4">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Días *</label>
                                        <input type="number" name="days" class="form-control form-control-lg rounded-3 py-3" value="{{ old('days', $package->days) }}" required min="1" placeholder="Ej: 5" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Noches *</label>
                                        <input type="number" name="nights" class="form-control form-control-lg rounded-3 py-3" value="{{ old('nights', $package->nights) }}" required min="0" placeholder="Ej: 4" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Precio base desde (€) *</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text fw-bold" style="background: #f0e9e1; border: 1px solid #d8d2c9;">€</span>
                                            <input type="number" name="base_price" step="0.01" min="0" class="form-control rounded-3 py-3"
                                                   value="{{ old('base_price', $package->base_price) }}" required placeholder="Ej: 1200.00"
                                                   style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                        </div>
                                        <small class="text-muted mt-2 d-block">Solo número con decimales (ej: 1200.00). Sin texto como "Desde".</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-dark">Precio por día adicional (€) (opcional)</label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text fw-bold" style="background: #f0e9e1; border: 1px solid #d8d2c9;">€</span>
                                            <input type="number" name="extra_day_price" step="0.01" min="0" class="form-control rounded-3 py-3"
                                                   value="{{ old('extra_day_price', $package->extra_day_price) }}" placeholder="Ej: 150.00"
                                                   style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                        </div>
                                        <small class="text-muted mt-2 d-block">Precio por persona por cada noche extra</small>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check mt-5 pt-2">
                                            <input type="checkbox" name="is_popular" value="1" class="form-check-input" id="is_popular" {{ old('is_popular', $package->is_popular) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold text-dark" for="is_popular">
                                                Marcar como Paquete Popular
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <label class="form-label fw-semibold text-dark fs-5">Descripción breve (para tarjetas y vista previa)</label>
                                <textarea name="brief_description" class="form-control rounded-3 py-3" rows="3" placeholder="Una descripción corta y atractiva del paquete (máx 200 caracteres)" style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'" maxlength="200">{{ old('brief_description', $package->brief_description) }}</textarea>
                                <small class="text-muted mt-2 d-block">Máximo 200 caracteres. Aparecerá en las tarjetas de paquetes.</small>
                            </div>

                            <!-- Sección 2: Lo que incluye -->
                            <div class="col-12 mt-6 pt-5">
                                <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom border-2 border-earth-beige">
                                    Lo que incluye el paquete
                                </h5>
                            </div>

                            <div class="col-12 mb-6">
                                <label class="form-label fw-semibold text-dark fs-5">Descripción detallada</label>
                                <textarea name="description" class="form-control rounded-3 py-3" rows="6" placeholder="Describe el paquete: itinerario, alojamientos, comidas, rutas gravel incluidas, experiencias especiales..." style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('description', $package->description) }}</textarea>
                            </div>

                            <div class="col-12 mb-6">
                                <label class="form-label fw-semibold text-dark fs-5">Lo que incluye (uno por línea) *</label>
                                <textarea name="highlights[]" class="form-control rounded-3 py-3" rows="10" required style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('highlights') ? implode("\n", (array) old('highlights')) : implode("\n", $package->highlights ?? []) }}</textarea>
                                <small class="text-muted mt-2 d-block">Escribe cada ítem en una línea nueva. Ejemplo:<br>2 Noches de Hotel<br>2 Rutas guiadas + GPS Track<br>Seguro de accidentes</small>
                            </div>

                            <!-- Sección 3: Multimedia -->
                            <div class="col-12 mt-6 pt-5">
                                <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom border-2 border-earth-beige">
                                    Multimedia
                                </h5>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Imagen actual (artística)</label>
                                    @if($package->image)
                                    <div class="mt-2 mb-4">
                                        <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 280px; object-fit: cover; width: 100%; border: 3px solid #e0d9cc;">
                                    </div>
                                    @else
                                    <p class="text-muted mt-2">No hay imagen cargada</p>
                                    @endif
                                    <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nueva imagen</label>
                                    <input type="file" name="image" id="imageInput" class="form-control form-control-lg rounded-3 py-3" accept="image/*">
                                    <small class="text-muted mt-2 d-block">JPG, PNG, WebP. Recomendado 1200×800 px o superior. Máx 10MB</small>
                                    <div class="mt-4" id="imagePreview" style="display:none;">
                                        <img id="previewImg" class="img-fluid rounded-3 shadow-sm" style="max-height: 280px; object-fit: cover; width: 100%;">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">PDF actual (itinerario detallado)</label>
                                    @if($package->pdf)
                                    <div class="mt-2 mb-4">
                                        <a href="{{ asset('storage/' . $package->pdf) }}" target="_blank" class="btn btn-outline-info rounded-pill px-5 py-3 fw-medium">
                                            <i class="fas fa-file-pdf me-2"></i> Ver PDF actual
                                        </a>
                                    </div>
                                    @else
                                    <p class="text-muted mt-2">No hay PDF cargado</p>
                                    @endif
                                    <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nuevo PDF</label>
                                    <input type="file" name="pdf" class="form-control form-control-lg rounded-3 py-3" accept=".pdf">
                                    <small class="text-muted mt-2 d-block">Máx 10MB. Ideal: itinerario, mapa, altimetría y reservas</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">PDF Bici Básica (info y especificaciones)</label>
                                    @if($package->bike_basic_pdf)
                                    <div class="mt-2 mb-4">
                                        <a href="{{ asset('storage/' . $package->bike_basic_pdf) }}" target="_blank" class="btn btn-outline-info rounded-pill px-5 py-3 fw-medium">
                                            <i class="fas fa-file-pdf me-2"></i> Ver PDF actual
                                        </a>
                                    </div>
                                    @else
                                    <p class="text-muted mt-2">No hay PDF cargado</p>
                                    @endif
                                    <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nuevo PDF</label>
                                    <input type="file" name="bike_basic_pdf" class="form-control form-control-lg rounded-3 py-3" accept=".pdf">
                                    <small class="text-muted mt-2 d-block">Máx 5MB</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">PDF Bici Alta Gama (info y especificaciones)</label>
                                    @if($package->bike_premium_pdf)
                                    <div class="mt-2 mb-4">
                                        <a href="{{ asset('storage/' . $package->bike_premium_pdf) }}" target="_blank" class="btn btn-outline-info rounded-pill px-5 py-3 fw-medium">
                                            <i class="fas fa-file-pdf me-2"></i> Ver PDF actual
                                        </a>
                                    </div>
                                    @else
                                    <p class="text-muted mt-2">No hay PDF cargado</p>
                                    @endif
                                    <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nuevo PDF</label>
                                    <input type="file" name="bike_premium_pdf" class="form-control form-control-lg rounded-3 py-3" accept=".pdf">
                                    <small class="text-muted mt-2 d-block">Máx 5MB</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">PDF Casco (info y tallas)</label>
                                    @if($package->helmet_pdf)
                                    <div class="mt-2 mb-4">
                                        <a href="{{ asset('storage/' . $package->helmet_pdf) }}" target="_blank" class="btn btn-outline-info rounded-pill px-5 py-3 fw-medium">
                                            <i class="fas fa-file-pdf me-2"></i> Ver PDF actual
                                        </a>
                                    </div>
                                    @else
                                    <p class="text-muted mt-2">No hay PDF cargado</p>
                                    @endif
                                    <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nuevo PDF</label>
                                    <input type="file" name="helmet_pdf" class="form-control form-control-lg rounded-3 py-3" accept=".pdf">
                                    <small class="text-muted mt-2 d-block">Máx 5MB</small>
                                </div>
                            </div>

                            <!-- Botones finales -->
                            <div class="col-12 mt-6 pt-4 d-flex flex-column flex-md-row gap-4 justify-content-end">
                                <a href="{{ route('admin.packages.index') }}" class="btn btn-lg btn-outline-secondary rounded-pill px-5 py-3 fw-medium">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn btn-lg fw-bold text-white rounded-pill px-5 py-3 shadow-lg hover-lift" style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.35s ease;">
                                    <i class="fas fa-save me-2"></i> Actualizar Paquete
                                </button>
                            </div>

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

<style>
.hover-lift:hover {
    transform: translateY(-6px) scale(1.03);
    box-shadow: 0 20px 40px rgba(139, 111, 71, 0.25) !important;
}
</style>
@endsection
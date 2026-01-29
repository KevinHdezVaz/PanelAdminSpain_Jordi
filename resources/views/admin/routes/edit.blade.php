@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 py-lg-6" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11 col-xxl-10">

            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" style="background: white; border-radius: 28px; box-shadow: 0 25px 70px rgba(139,111,71,0.10);">

                <div class="card-header bg-gradient border-0 py-6 px-5 px-lg-6 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark" style="font-size: 2.1rem; letter-spacing: -0.6px;">
                            Editar Ruta
                        </h4>
                        <p class="text-muted mb-0 fs-5 fw-light">
                            {{ $route->name }}
                        </p>
                    </div>
                    <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary rounded-pill px-5 py-3 fw-medium">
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

                    <form method="POST" action="{{ route('admin.routes.update', $route->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4 g-lg-5">

                            <div class="col-12">
                                <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom border-2 border-earth-beige">
                                    Datos básicos de la ruta
                                </h5>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Nombre de la ruta *</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3 py-3" value="{{ old('name', $route->name) }}" required placeholder="Ej: Ruta Viñedos del Empordà" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark">Slug (URL amigable) *</label>
                                <input type="text" name="slug" class="form-control form-control-lg rounded-3 py-3" value="{{ old('slug', $route->slug) }}" required placeholder="Ej: ruta-vinedos-emporda" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                <small class="text-muted mt-2 d-block">Cambiar el slug afecta la URL pública</small>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Distancia (km)</label>
                                        <input type="text" name="distance" class="form-control form-control-lg rounded-3 py-3" value="{{ old('distance', $route->distance) }}" placeholder="Ej: 68 km" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Desnivel (m)</label>
                                        <input type="text" name="elevation" class="form-control form-control-lg rounded-3 py-3" value="{{ old('elevation', $route->elevation) }}" placeholder="Ej: 1450 m" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Duración aproximada</label>
                                        <input type="text" name="duration" class="form-control form-control-lg rounded-3 py-3" value="{{ old('duration', $route->duration) }}" placeholder="Ej: 6-8 horas" style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Dificultad *</label>
                                        <select name="difficulty" class="form-select form-select-lg rounded-3 py-3" required style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                            <option value="Fácil" {{ old('difficulty', $route->difficulty) == 'Fácil' ? 'selected' : '' }}>Fácil</option>
                                            <option value="Media" {{ old('difficulty', $route->difficulty) == 'Media' ? 'selected' : '' }}>Media</option>
                                            <option value="Difícil" {{ old('difficulty', $route->difficulty) == 'Difícil' ? 'selected' : '' }}>Difícil</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Link Strava</label>
                                        <input type="url" name="strava_link" class="form-control form-control-lg rounded-3 py-3" value="{{ old('strava_link', $route->strava_link) }}" placeholder="https://www.strava.com/routes/..." style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold text-dark">Link Wikiloc</label>
                                        <input type="url" name="wikiloc_link" class="form-control form-control-lg rounded-3 py-3" value="{{ old('wikiloc_link', $route->wikiloc_link) }}" placeholder="https://es.wikiloc.com/rutas/..." style="border: 1px solid #d8d2c9; transition: all 0.3s;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <label class="form-label fw-semibold text-dark fs-5">Descripción detallada</label>
                                <textarea name="description" class="form-control rounded-3 py-3" rows="8" placeholder="Describe la ruta..." style="border: 1px solid #d8d2c9; transition: all 0.3s; resize: vertical;" onfocus="this.style.borderColor='#8B6F47'; this.style.boxShadow='0 0 0 0.25rem rgba(139,111,71,0.15)'" onblur="this.style.borderColor='#d8d2c9'; this.style.boxShadow='none'">{{ old('description', $route->description) }}</textarea>
                            </div>

                            <div class="col-12 mt-6 pt-5">
                                <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom border-2 border-earth-beige">
                                    Contenido visible en la página web (lo que ve el cliente)
                                </h5>
                            </div>

                            <div class="col-12 mb-6">
                                <label class="form-label fw-semibold text-dark fs-5">Frase atractiva debajo del título principal</label>
                                <input type="text" name="tagline" class="form-control form-control-lg rounded-3 py-3" value="{{ old('tagline', $route->tagline) }}" placeholder="Ej: Una experiencia única en gravel por el corazón del Empordà">
                                <small class="text-muted mt-2 d-block">Aparece grande y visible en la parte superior de la página</small>
                            </div>

                            <div class="col-12 mb-6">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <label class="form-label fw-bold text-dark fs-5 m-0">Puntos destacados de la ruta</label>
                                    <button type="button" class="btn btn-outline-earth-brown btn-lg px-4" data-bs-toggle="modal" data-bs-target="#highlightModal">
                                        + Añadir punto destacado
                                    </button>
                                </div>
                                <div id="highlights-preview" class="row g-4"></div>
                                <input type="hidden" name="highlights_json" id="highlights_json" value="{{ old('highlights_json', json_encode($route->highlights ?? [])) }}">
                            </div>

                            <div class="col-12 mb-6">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <label class="form-label fw-bold text-dark fs-5 m-0">Consejos útiles</label>
                                    <button type="button" class="btn btn-outline-earth-brown btn-lg px-4" data-bs-toggle="modal" data-bs-target="#tipModal">
                                        + Añadir consejo
                                    </button>
                                </div>
                                <div id="tips-preview" class="row g-4"></div>
                                <input type="hidden" name="tips_json" id="tips_json" value="{{ old('tips_json', json_encode($route->tips ?? [])) }}">
                            </div>

                            <div class="col-12 mb-6">
                                <label class="form-label fw-semibold text-dark fs-5 mb-3">Información rápida (aparece en tarjetas laterales)</label>
                                <small class="text-muted d-block mb-4">Rellena solo los que desees mostrar. Todos son opcionales.</small>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-medium">Tipo de ruta</label>
                                        <input type="text" name="quick_type" class="form-control rounded-3 py-3"
                                               value="{{ old('quick_type', collect($route->quick_info)->firstWhere('label', 'Tipo')['value'] ?? '') }}"
                                               placeholder="Ej: Gravel / MTB">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-medium">Región</label>
<input type="text" name="quick_region" class="form-control rounded-3 py-3"
       value="{{ old('quick_region', collect($route->quick_info)->firstWhere('label', 'Región')['value'] ?? '') }}"
       placeholder="Ej: Empordà, Catalunya">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-medium">Superficie principal</label>
<input type="text" name="quick_superficie" class="form-control rounded-3 py-3"
       value="{{ old('quick_superficie', collect($route->quick_info)->firstWhere('label', 'Superficie')['value'] ?? '') }}"
       placeholder="Ej: 70% tierra / 30% asfalto">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-medium">Época ideal</label>

<input type="text" name="quick_epoca" class="form-control rounded-3 py-3"
       value="{{ old('quick_epoca', collect($route->quick_info)->firstWhere('label', 'Época ideal')['value'] ?? '') }}"
       placeholder="Ej: Primavera - Otoño">
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mb-6">
                                <label class="form-label fw-semibold text-dark fs-5 mb-3">Qué incluye el Pack Completo de descarga</label>
                                <textarea name="download_pack_features_text" class="form-control rounded-3 py-3" rows="7" placeholder="Escribe uno por línea...">{{ old('download_pack_features_text', implode("\n", $route->download_pack_features ?? [])) }}</textarea>
                                <small class="text-muted mt-2 d-block">Una característica por línea. Muy fácil de editar después.</small>
                            </div>

                            <div class="col-12 mt-6 pt-5">
                                <h5 class="fw-bold text-dark mb-4 pb-3 border-bottom border-2 border-earth-beige">
                                    Multimedia
                                </h5>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Imagen principal actual</label>
                                    @if($route->image)
                                    <div class="mt-2 mb-3">
                                        <img src="{{ asset('storage/' . $route->image) }}" alt="{{ $route->name }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 280px; object-fit: cover; width: 100%; border: 3px solid #e0d9cc;">
                                    </div>
                                    <a href="{{ route('admin.routes.destroyImage', $route->id) }}" class="btn btn-sm btn-outline-danger rounded-pill px-4" onclick="return confirm('¿Eliminar la imagen principal actual?')">
                                        <i class="fas fa-trash-alt me-1"></i> Eliminar imagen
                                    </a>
                                    @else
                                    <p class="text-muted mt-2">No hay imagen principal cargada</p>
                                    @endif
                                    <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nueva imagen principal</label>
                                    <input type="file" name="image" class="form-control form-control-lg rounded-3 py-3" accept="image/*">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">PDF actual (guía o track)</label>
                                    @if($route->pdf)
                                    <div class="mt-2 mb-3">
                                        <a href="{{ asset('storage/' . $route->pdf) }}" target="_blank" class="btn btn-outline-info rounded-pill px-5 py-3 fw-medium">
                                            <i class="fas fa-file-pdf me-2"></i> Ver PDF actual
                                        </a>
                                    </div>
                                    @else
                                    <p class="text-muted mt-2">No hay PDF cargado</p>
                                    @endif
                                    <label class="form-label fw-semibold text-dark mt-4">Cambiar / Subir nuevo PDF</label>
                                    <input type="file" name="pdf" class="form-control form-control-lg rounded-3 py-3" accept=".pdf">
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <label class="form-label fw-bold text-dark fs-5 mb-4">Galería de la ruta</label>

                                @if($route->media->isNotEmpty())
                                <div class="row g-3 mb-5">
                                    @foreach($route->media as $media)
                                    <div class="col-md-3 col-sm-6">
                                        <div class="card border shadow-sm h-100 position-relative">
                                            @if($media->type === 'image')
                                            <img src="{{ asset('storage/' . $media->url) }}" class="card-img-top object-cover" style="height: 160px;" alt="Galería">
                                            @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 160px;">
                                                <i class="fas fa-video fa-3x text-muted"></i>
                                            </div>
                                            <small class="text-center text-muted p-2 d-block">Video</small>
                                            @endif
                                            <div class="card-body p-2 text-center">
                                                <small class="d-block text-truncate">{{ basename($media->url) ?: 'Enlace externo' }}</small>
                                            </div>
                                            <form action="{{ route('admin.routes.media.destroy', [$route->id, $media->id]) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger rounded-circle p-1" onclick="return confirm('¿Eliminar este elemento de la galería?')">
                                                    <i class="fas fa-trash-alt fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <p class="text-muted text-center mb-5">Aún no hay elementos en la galería.</p>
                                @endif

                                <div class="mb-5">
                                    <label class="form-label fw-semibold text-dark">Añadir imágenes (puedes seleccionar varias)</label>
                                    <input type="file" name="gallery_images[]" class="form-control form-control-lg rounded-3 py-3" accept="image/*" multiple>
                                    <small class="text-muted mt-2 d-block">JPG, PNG, WebP. Máx 3MB por imagen.</small>
                                </div>

                                <div class="mb-5">
                                    <label class="form-label fw-semibold text-dark">Añadir videos (YouTube, Vimeo, etc.)</label>
                                    <textarea name="gallery_videos[]" class="form-control rounded-3 py-3" rows="5" placeholder="Pega una URL por línea&#10;https://www.youtube.com/watch?v=...&#10;https://vimeo.com/..."></textarea>
                                    <small class="text-muted mt-2 d-block">Una URL por línea. Miniatura automática para YouTube.</small>
                                </div>
                            </div>

                            <div class="col-12 mt-6 pt-4 d-flex flex-column flex-md-row gap-4 justify-content-end">
                                <a href="{{ route('admin.routes.index') }}" class="btn btn-lg btn-outline-secondary rounded-pill px-5 py-3 fw-medium">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn btn-lg fw-bold text-white rounded-pill px-5 py-3 shadow-lg hover-lift" style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.35s ease;">
                                    <i class="fas fa-save me-2"></i> Actualizar Ruta
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="highlightModal" tabindex="-1" aria-labelledby="highlightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4">
            <div class="modal-header py-4 px-5">
                <h5 class="modal-title fw-bold fs-4" id="highlightModalLabel">Añadir Punto Destacado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-5">
                <div class="mb-4">
                    <label class="form-label">Icono</label>
                    <select class="form-select form-select-lg" id="highlight-icon">
                        <option value="✨">✨ General / Destacado</option>
                        <option value="🏔️">🏔️ Montaña / Vistas</option>
                        <option value="🍷">🍷 Gastronomía / Vino</option>
                        <option value="🌊">🌊 Costa / Mar</option>
                        <option value="🏰">🏰 Patrimonio / Cultura</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label">Título</label>
                    <input type="text" class="form-control form-control-lg" id="highlight-title" placeholder="Ej: Vistas al mar">
                </div>
                <div class="mb-4">
                    <label class="form-label">Descripción corta</label>
                    <textarea class="form-control form-control-lg" id="highlight-desc" rows="4" placeholder="Ej: Paisajes impresionantes con viñedos y costa..."></textarea>
                </div>
            </div>
            <div class="modal-footer px-5 py-4">
                <button type="button" class="btn btn-outline-secondary px-5 py-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-earth-brown text-black px-5 py-3" id="save-highlight">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tipModal" tabindex="-1" aria-labelledby="tipModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4">
            <div class="modal-header py-4 px-5">
                <h5 class="modal-title fw-bold fs-4" id="tipModalLabel">Añadir Consejo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-5">
                <div class="mb-4">
                    <label class="form-label">Icono</label>
                    <select class="form-select form-select-lg" id="tip-icon">
                        <option value="💡">💡 Consejo general</option>
                        <option value="✅">✅ Correcto / Recomendado</option>
                        <option value="⚠️">⚠️ Advertencia</option>
                        <option value="📱">📱 Navegación / Tecnología</option>
                        <option value="🌱">🌱 Sostenibilidad / Naturaleza</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label">Título del consejo</label>
                    <input type="text" class="form-control form-control-lg" id="tip-title" placeholder="Ej: Hidratación">
                </div>
                <div class="mb-4">
                    <label class="form-label">Texto del consejo</label>
                    <textarea class="form-control form-control-lg" id="tip-content" rows="4" placeholder="Ej: Lleva mínimo 2 litros de agua..."></textarea>
                </div>
            </div>
            <div class="modal-footer px-5 py-4">
                <button type="button" class="btn btn-outline-secondary px-5 py-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-earth-brown text-black px-5 py-3" id="save-tip">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script>
let highlights = @json($route->highlights ?? []);
let tips = @json($route->tips ?? []);

document.addEventListener('DOMContentLoaded', () => {
    highlights.forEach((item, index) => {
        addPreview('highlights-preview', { ...item, index }, 'highlight');
    });
    document.getElementById('highlights_json').value = JSON.stringify(highlights);

    tips.forEach((item, index) => {
        addPreview('tips-preview', { ...item, index }, 'tip');
    });
    document.getElementById('tips_json').value = JSON.stringify(tips);
});

function addPreview(containerId, data, type) {
    const container = document.getElementById(containerId);
    const card = document.createElement('div');
    card.className = 'col-md-6';
    card.innerHTML = `
        <div class="card border shadow-sm rounded-3 p-3 mb-3">
            <div class="d-flex align-items-center mb-2">
                <span class="fs-3 me-3">${data.icon}</span>
                <h6 class="m-0">${data.title || data.title}</h6>
            </div>
            <p class="small text-muted mb-2">${(data.desc || data.content || '').substring(0, 60)}${(data.desc || data.content || '').length > 60 ? '...' : ''}</p>
            <button type="button" class="btn btn-sm btn-outline-danger remove-preview" data-index="${data.index}" data-type="${type}">Eliminar</button>
        </div>
    `;
    container.appendChild(card);
}

document.getElementById('save-highlight').addEventListener('click', () => {
    const icon = document.getElementById('highlight-icon').value;
    const title = document.getElementById('highlight-title').value.trim();
    const desc = document.getElementById('highlight-desc').value.trim();
    if (title) {
        const index = highlights.length;
        highlights.push({ icon, title, desc });
        addPreview('highlights-preview', { icon, title, desc, index }, 'highlight');
        document.getElementById('highlights_json').value = JSON.stringify(highlights);
        bootstrap.Modal.getInstance(document.getElementById('highlightModal')).hide();
        document.getElementById('highlight-title').value = '';
        document.getElementById('highlight-desc').value = '';
    }
});

document.getElementById('save-tip').addEventListener('click', () => {
    const icon = document.getElementById('tip-icon').value;
    const title = document.getElementById('tip-title').value.trim();
    const content = document.getElementById('tip-content').value.trim();
    if (title) {
        const index = tips.length;
        tips.push({ icon, title, content });
        addPreview('tips-preview', { icon, title, content, index }, 'tip');
        document.getElementById('tips_json').value = JSON.stringify(tips);
        bootstrap.Modal.getInstance(document.getElementById('tipModal')).hide();
        document.getElementById('tip-title').value = '';
        document.getElementById('tip-content').value = '';
    }
});

document.addEventListener('click', e => {
    if (e.target.classList.contains('remove-preview')) {
        const type = e.target.dataset.type;
        const index = parseInt(e.target.dataset.index);
        if (type === 'highlight') {
            highlights.splice(index, 1);
            document.getElementById('highlights_json').value = JSON.stringify(highlights);
        } else if (type === 'tip') {
            tips.splice(index, 1);
            document.getElementById('tips_json').value = JSON.stringify(tips);
        }
        e.target.closest('.col-md-6').remove();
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
@extends('layouts.app')

@section('title', 'Revisar Historia Pendiente')

@section('content')
    <div class="container-fluid py-5 py-lg-6" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-11 col-xxl-10">
                <div class="card border-0 shadow-xl rounded-4 overflow-hidden" style="background: white; border-radius: 28px; box-shadow: 0 25px 70px rgba(139,111,71,0.10);">
                    
                    <!-- Header -->
                    <div class="card-header bg-gradient border-0 py-6 px-5 px-lg-6 d-flex justify-content-between align-items-center flex-wrap gap-4">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <span class="badge rounded-pill px-3 py-2 text-white shadow-sm" style="background: #8B6F47; font-weight: 500;">
                                    ID: {{ $story->id }}
                                </span>
                                <span class="badge rounded-pill px-3 py-2 shadow-sm" style="background: #fff3cd; color: #856404; font-weight: 500;">
                                    <i class="fas fa-clock me-1"></i> Pendiente de Revisión
                                </span>
                            </div>
                            <h4 class="mb-1 fw-bold text-dark" style="font-size: 2.1rem; letter-spacing: -0.6px;">
                                Revisar Historia
                            </h4>
                            <p class="text-muted mb-0 fs-5 fw-light">
                                Enviada por <span class="fw-medium text-earth-brown">{{ $story->author_name ?? 'Anónimo' }}</span>
                            </p>
                        </div>
                        <a href="{{ route('admin.pending-stories.index') }}" class="btn btn-outline-secondary rounded-pill px-5 py-3 fw-medium shadow-sm hover-lift bg-white">
                            <i class="fas fa-arrow-left me-2"></i> Volver a la lista
                        </a>
                    </div>

                    <!-- Mensaje global -->
                    <div id="global-message" class="d-none alert alert-dismissible fade show m-5" role="alert"></div>

                    <!-- Contenido principal -->
                    <div class="card-body p-5 p-lg-6 pt-lg-5">
                        <div class="row g-5">
                            <!-- Vista previa -->
                            <div class="col-lg-8">
                                <div class="bg-white p-6 rounded-4 shadow-sm border border-earth-brown/10 h-100">
                                    <!-- Meta -->
                                    <div class="d-flex flex-wrap gap-4 p-4 rounded-4 mb-5" style="background-color: #fcfbf9; border: 1px dashed #e0d8cc;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 40px; height: 40px; background: #A68A64;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Autor</small>
                                                <span class="fw-medium">{{ $story->author_name ?? 'Anónimo' }}</span>
                                            </div>
                                        </div>
                                        @if ($story->author_email)
                                            <div class="d-flex align-items-center gap-3 border-start ps-4 border-earth-brown/20">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 40px; height: 40px; background: #Bcaf95;">
                                                    <i class="fas fa-envelope"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Email</small>
                                                    <span class="fw-medium text-dark">{{ $story->author_email }}</span>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-flex align-items-center gap-3 border-start ps-4 border-earth-brown/20">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 40px; height: 40px; background: #d0c4b4;">
                                                <i class="fas fa-calendar-alt"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Fecha Envío</small>
                                                <span class="fw-medium">{{ $story->created_at->format('d/m/Y H:i') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <h2 class="display-6 fw-bold text-dark mb-4" style="line-height: 1.3;">
                                        {{ $story->title ?? 'Sin título' }}
                                    </h2>

                                    @if ($story->image_path)
                                        <div class="mb-5 position-relative overflow-hidden rounded-4 shadow-lg group">
                                            <img src="{{ Storage::url($story->image_path) }}" alt="Foto enviada"
                                                 class="img-fluid w-100 object-fit-cover transition-transform duration-700 hover:scale-105"
                                                 style="max-height: 500px;">
                                            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-to-t from-black/60 to-transparent">
                                                <span class="badge bg-white text-dark shadow-sm">
                                                    <i class="fas fa-image me-1"></i> Imagen de Portada
                                                </span>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="prose prose-lg max-w-none text-dark">
                                        @if($story->excerpt)
                                            <div class="p-4 rounded-3 border-start border-4 border-earth-brown mb-5 bg-light fst-italic text-muted">
                                                <i class="fas fa-quote-left me-2 text-earth-brown opacity-50"></i>
                                                {{ $story->excerpt }}
                                            </div>
                                        @endif
                                        <div class="whitespace-pre-wrap leading-relaxed fs-5 fw-light" style="line-height: 1.8; color: #4a4a4a;">
                                            {!! nl2br(e($story->content)) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Acciones -->
                            <div class="col-lg-4">
                                <div class="sticky-top" style="top: 2rem; z-index: 10;">
                                    <!-- Aprobar -->
                                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
                                        <div class="card-header bg-success text-white py-3 px-4 fw-bold d-flex align-items-center gap-2"
                                             style="background: linear-gradient(135deg, #198754 0%, #20c997 100%);">
                                            <i class="fas fa-check-circle"></i> Aprobar Publicación
                                        </div>
                                        <div class="card-body p-4 bg-white">
                                            <form id="approveForm" action="{{ route('admin.pending-stories.approve', $story->id) }}" method="POST">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold text-xs text-uppercase text-muted">Título Final</label>
                                                    <input type="text" name="title" value="{{ old('title', $story->title) }}"
                                                           class="form-control form-control-lg bg-light border-0" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold text-xs text-uppercase text-muted">Slug URL</label>
                                                    <input type="text" name="slug" value="{{ old('slug', Str::slug($story->title ?? 'historia-comunidad-'.time())) }}"
                                                           class="form-control bg-light border-0 fs-6 text-muted" required>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold text-xs text-uppercase text-muted">Fecha</label>
                                                        <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}"
                                                               class="form-control bg-light border-0" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold text-xs text-uppercase text-muted">Categoría</label>
                                                        <select name="category" class="form-select bg-light border-0">
                                                            <option value="Experiencias Gravel" {{ old('category', $story->category) == 'Experiencias Gravel' ? 'selected' : '' }}>Experiencias Gravel</option>
                                                            <option value="Proveedores del Empordà" {{ old('category', $story->category) == 'Proveedores del Empordà' ? 'selected' : '' }}>Proveedores del Empordà</option>
                                                            <option value="Noticias & Actualidad" {{ old('category', $story->category) == 'Noticias & Actualidad' ? 'selected' : '' }}>Noticias & Actualidad</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold text-xs text-uppercase text-muted">Notas Internas</label>
                                                    <textarea name="admin_notes" rows="2" class="form-control bg-light border-0" placeholder="Opcional...">{{ old('admin_notes', $story->admin_notes) }}</textarea>
                                                </div>
                                                <button type="submit" id="approveBtn" class="btn btn-lg w-100 fw-bold text-white rounded-pill shadow-lg hover-lift-success transition-all" style="background: linear-gradient(135deg, #198754 0%, #20c997 100%); border: none;">
                                                    <span id="approveText">Publicar Ahora</span>
                                                    <span id="approveSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Rechazar y Eliminar -->
                                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                                        <div class="card-body p-4">
                                            <h6 class="fw-bold text-dark mb-4 px-1 border-bottom pb-2">Otras Acciones</h6>

                                            <!-- Rechazar -->
                                            <div class="mb-4">
                                                <button class="btn btn-outline-danger w-100 rounded-pill fw-medium mb-3 hover-lift-danger" type="button" data-bs-toggle="collapse" data-bs-target="#rejectCollapse">
                                                    <i class="fas fa-times-circle me-2"></i> Rechazar Historia
                                                </button>
                                                <div class="collapse" id="rejectCollapse">
                                                    <div class="card card-body bg-light border-0 p-3 rounded-4">
                                                        <form id="rejectForm" action="{{ route('admin.pending-stories.reject', $story->id) }}" method="POST">
                                                            @csrf
                                                            <textarea name="admin_notes" rows="2" class="form-control bg-white border-0 mb-2 text-sm" placeholder="Motivo del rechazo..."></textarea>
                                                            <button type="submit" id="rejectBtn" class="btn btn-sm btn-danger w-100 rounded-pill">
                                                                <span id="rejectText">Confirmar Rechazo</span>
                                                                <span id="rejectSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Eliminar -->
                                            <div class="text-center">
                                                <form id="deleteForm" action="{{ route('admin.pending-stories.destroy', $story->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" id="deleteBtn" class="btn btn-link text-muted hover-text-danger text-decoration-none text-sm">
                                                        <i class="fas fa-trash-alt me-1"></i> Eliminar permanentemente
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {
    const globalMessage = document.getElementById('global-message');

    function showMessage(type, title, text) {
        globalMessage.className = `alert alert-${type} alert-dismissible fade show m-5`;
        globalMessage.innerHTML = `
            <strong>${title}</strong> ${text}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        globalMessage.classList.remove('d-none');
        setTimeout(() => globalMessage.classList.add('d-none'), 10000);
    }

    async function handleFormSubmit(formId, successRedirect = true) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Procesando...';

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    redirect: 'follow'  // Sigue el 302
                });

                // Si fue redirect (302), obtener la URL final
                if (response.redirected) {
                    showMessage('success', '¡Éxito!', 'Acción completada. Redirigiendo...');
                    setTimeout(() => location.href = response.url, 1500);
                    return;
                }

                let data;
                const text = await response.text();

                try {
                    data = JSON.parse(text);
                } catch (jsonErr) {
                    console.log('Respuesta no es JSON:', text.substring(0, 200));
                    throw new Error('Respuesta no es JSON válida');
                }

                console.log('Respuesta:', response.status, data);

                if (response.ok) {
                    showMessage('success', '¡Éxito!', data.message || 'Acción realizada correctamente.');
                    if (successRedirect) {
                        setTimeout(() => location.href = '{{ route('admin.pending-stories.index') }}', 1500);
                    }
                } else if (response.status === 422) {
                    const errors = Object.values(data.errors || {}).flat().join('<br>');
                    showMessage('danger', 'Error de validación', errors || 'Corrige los campos requeridos.');
                } else {
                    showMessage('danger', 'Error ' + response.status, data.message || 'Algo salió mal.');
                }
            } catch (err) {
                console.error('Fetch error:', err);
                showMessage('danger', 'Error de conexión', err.message || 'No se pudo conectar al servidor. Verifica tu internet o intenta más tarde.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    }

    handleFormSubmit('approveForm');
    handleFormSubmit('rejectForm');
    handleFormSubmit('deleteForm', false);
});
</script>

<style>
    .hover-lift, .hover-lift-success, .hover-lift-danger {
        transition: all 0.35s ease;
    }
    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .hover-lift-success:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(25,135,84,0.3) !important;
    }
    .hover-lift-danger:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(220,53,69,0.25) !important;
    }
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 3px rgba(139, 111, 71, 0.1);
        background-color: #fff;
    }
    .text-earth-brown { color: #8B6F47; }
    .hover-text-danger:hover { color: #dc3545 !important; }
</style>
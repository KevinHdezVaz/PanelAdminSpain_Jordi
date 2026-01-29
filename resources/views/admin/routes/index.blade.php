@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            <!-- Card principal -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
                 style="background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(139,111,71,0.12);">

                <!-- Header -->
                <div class="card-header bg-gradient border-0 py-4 px-5 d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(90deg, #f8f5f2, #f0e9e1);">
                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 1.6rem;">Gestión de Rutas Ciclistas</h5>
                    <a href="{{ route('admin.routes.create') }}"
                       class="btn btn-lg fw-bold text-white rounded-pill px-5 py-3 shadow-sm hover-lift"
                       style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                        + Nueva Ruta
                    </a>
                </div>

                <div class="card-body p-5">

                    @if(session('success'))
                    <div class="alert alert-success border-0 rounded-3 mb-4 d-flex align-items-center" role="alert"
                         style="background: rgba(107,142,35,0.1); color: #6B8E23;">
                        <i class="fas fa-check-circle me-3 fa-lg"></i>
                        {{ session('success') }}
                    </div>
                    @endif

                    <!-- Tabla -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" style="border-collapse: separate; border-spacing: 0 0.75rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 fw-semibold text-muted" style="border-top-left-radius: 12px;">Imagen</th>
                                    <th class="py-3 fw-semibold text-muted">Nombre</th>
                                    <th class="py-3 fw-semibold text-muted">Distancia</th>
                                    <th class="py-3 fw-semibold text-muted">Desnivel</th>
                                    <th class="py-3 fw-semibold text-muted">Dificultad</th>
                                    <th class="py-3 fw-semibold text-muted">Galería</th> <!-- ← NUEVA COLUMNA -->
                                    <th class="py-3 fw-semibold text-muted text-end pe-4" style="border-top-right-radius: 12px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($routes as $route)
                                <tr class="bg-white shadow-sm rounded-3 transition-all"
                                    style="transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);"
                                    onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 30px rgba(139,111,71,0.15)'"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 10px rgba(0,0,0,0.05)'">

                                    <!-- Imagen principal -->
                                    <td class="ps-4 py-3">
                                        @if($route->image)
                                            <img src="{{ asset('storage/' . $route->image) }}"
                                                 alt="{{ $route->name }}"
                                                 width="90" height="90"
                                                 class="rounded-3 object-cover shadow-sm"
                                                 style="border: 2px solid #e0d9cc;">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-light rounded-3"
                                                 style="width: 90px; height: 90px; border: 2px dashed #d0c8b8;">
                                                <i class="fas fa-image text-muted fa-2x"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-3 fw-medium">{{ $route->name }}</td>
                                    <td class="py-3">{{ $route->distance ?? '—' }} km</td>
                                    <td class="py-3">{{ $route->elevation ?? '—' }} m</td>
                                    <td class="py-3">
                                        <span class="badge rounded-pill px-4 py-2 fw-semibold fs-6
                                            {{ $route->difficulty == 'Fácil' ? 'bg-success text-white' :
                                               ($route->difficulty == 'Media' ? 'bg-warning text-dark' : 'bg-danger text-white') }}">
                                            {{ $route->difficulty ?? '—' }}
                                        </span>
                                    </td>

                                    <!-- NUEVA COLUMNA: Galería -->
                                    <td class="py-3">
                                        @php
                                            $mediaCount = $route->media->count();
                                        @endphp
                                        @if($mediaCount > 0)
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                                    {{ $mediaCount }}
                                                </span>
                                                <small class="text-muted">
                                                    {{ $mediaCount === 1 ? 'elemento' : 'elementos' }}
                                                </small>

                                                <!-- Vista previa de primeras 2-3 imágenes (opcional) -->
                                                @foreach($route->media->take(3) as $media)
                                                    @if($media->type === 'image')
                                                        <img src="{{ asset('storage/' . $media->url) }}"
                                                             alt="Galería"
                                                             width="40" height="40"
                                                             class="rounded-circle object-cover border border-light shadow-sm">
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted small">— Sin galería</span>
                                        @endif
                                    </td>

                                    <!-- Acciones -->
                                    <td class="py-3 text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                                            <a href="{{ route('admin.routes.edit', $route->id) }}"
                                               class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-medium hover-lift">
                                                <i class="fas fa-edit me-1"></i> Editar
                                            </a>

                                            <form action="{{ route('admin.routes.destroy', $route->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-pill px-4 fw-medium"
                                                        onclick="return confirm('¿Seguro que quieres eliminar esta ruta y todos sus archivos?')">
                                                    <i class="fas fa-trash-alt me-1"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted fs-5">
                                        <i class="fas fa-route fa-3x mb-3 text-muted opacity-50"></i><br>
                                        No hay rutas creadas aún.<br>
                                        <a href="{{ route('admin.routes.create') }}" class="text-primary fw-medium">¡Crea tu primera ruta ahora!</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($routes->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $routes->links('pagination::bootstrap-5') }}
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 20px 40px rgba(139, 111, 71, 0.25) !important;
    }
    .transition-all {
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
</style>
@endsection
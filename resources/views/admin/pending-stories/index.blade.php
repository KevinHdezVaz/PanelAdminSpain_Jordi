@extends('layouts.app')

@section('title', 'Historias Pendientes de Moderación')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            <!-- Card principal -->
            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" 
                 style="background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(139,111,71,0.12);">

                <!-- Header -->
                <div class="card-header bg-gradient border-0 py-5 px-5 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background: linear-gradient(90deg, #f8f5f2, #f0e9e1);">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark" style="font-size: 1.8rem; letter-spacing: -0.5px;">
                            Historias de la Comunidad
                        </h4>
                        <p class="text-muted mb-0" style="font-size: 1rem;">
                            Gestiona y modera el contenido enviado por usuarios
                        </p>
                    </div>
                    
                    <!-- Filtros -->
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('admin.pending-stories.index') }}"
                           class="btn btn-sm rounded-pill px-4 fw-medium hover-lift {{ !request('status') ? 'btn-dark' : 'btn-outline-secondary' }}"
                           style="{{ !request('status') ? 'background: #8B6F47; border-color: #8B6F47;' : '' }}">
                            <i class="fas fa-clock me-2"></i> Pendientes
                        </a>
                        <a href="{{ route('admin.pending-stories.index') }}?status=approved"
                           class="btn btn-sm rounded-pill px-4 fw-medium hover-lift {{ request('status') === 'approved' ? 'btn-success' : 'btn-outline-success' }}">
                            <i class="fas fa-check me-2"></i> Aprobadas
                        </a>
                        <a href="{{ route('admin.pending-stories.index') }}?status=rejected"
                           class="btn btn-sm rounded-pill px-4 fw-medium hover-lift {{ request('status') === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                            <i class="fas fa-times me-2"></i> Rechazadas
                        </a>
                    </div>
                </div>

                <div class="card-body p-5">
                    
                    @if (session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-5 d-flex align-items-center" role="alert"
                             style="background: rgba(107,142,35,0.1); color: #6B8E23;">
                            <i class="fas fa-check-circle fa-lg me-3"></i>
                            <div>
                                <strong class="fs-5">¡Éxito!</strong> {{ session('success') }}
                            </div>
                        </div>
                    @endif

                    @if ($pendingStories->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-5x text-muted opacity-50 mb-4"></i>
                            <h5 class="text-muted fw-light mb-3">No hay historias en este estado</h5>
                            <p class="text-muted small">Cambia el filtro o espera nuevos envíos.</p>
                        </div>
                    @else
                        <!-- Tabla -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" style="border-collapse: separate; border-spacing: 0 0.75rem;">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4 py-3 fw-semibold text-muted" style="border-top-left-radius: 12px;">Título</th>
                                        <th class="py-3 fw-semibold text-muted">Enviado por</th>
                                        <th class="py-3 fw-semibold text-muted">Categoría</th>
                                        <th class="py-3 fw-semibold text-muted">Fecha</th>
                                        <th class="py-3 fw-semibold text-muted text-end pe-4" style="border-top-right-radius: 12px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendingStories as $story)
                                        <tr class="bg-white shadow-sm rounded-3 transition-all hover-lift" 
                                            style="transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);">
                                            
                                            <td class="ps-4 py-3">
                                                <div class="fw-medium text-dark line-clamp-1" style="max-width: 250px;">
                                                    {{ $story->title ?? 'Sin título' }}
                                                </div>
                                            </td>
                                            
                                            <td class="py-3">
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark fw-medium">{{ $story->author_name ?? 'Anónimo' }}</span>
                                                    @if ($story->author_email)
                                                        <small class="text-muted">{{ $story->author_email }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            
                                            <td class="py-3">
                                                <span class="badge rounded-pill fw-normal px-3 py-2" 
                                                      style="background-color: #f8f5f2; color: #8B6F47; border: 1px solid #e0d8cc;">
                                                    {{ $story->category ?? 'General' }}
                                                </span>
                                            </td>
                                            
                                            <td class="py-3 text-muted">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                {{ $story->created_at->format('d/m/Y H:i') }}
                                            </td>
                                            
                                            <td class="py-3 text-end pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="{{ route('admin.pending-stories.show', $story->id) }}"
                                                       class="btn btn-sm rounded-pill px-3 fw-medium hover-lift"
                                                       style="border: 1px solid #8B6F47; color: #8B6F47; background: transparent;">
                                                        <i class="fas fa-eye me-1"></i> Ver
                                                    </a>
                                                    
                                                    <form action="{{ route('admin.pending-stories.destroy', $story->id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('¿Seguro que quieres eliminar esta historia?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 hover-lift border-0">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <div class="d-flex justify-content-center mt-5">
                            {{ $pendingStories->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
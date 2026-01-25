@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            <!-- Card principal -->
            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" 
                 style="background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(139,111,71,0.12);">

                <!-- Header con gradiente -->
                <div class="card-header bg-gradient border-0 py-5 px-5 d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(90deg, #f8f5f2, #f0e9e1);">
                    <h4 class="mb-0 fw-bold text-dark" style="font-size: 1.8rem; letter-spacing: -0.5px;">
                        Gestión del Blog
                    </h4>
                    <a href="{{ route('admin.blog.create') }}" 
                       class="btn btn-lg fw-bold text-white rounded-pill px-5 py-3 shadow-sm hover-lift"
                       style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                        + Nueva Entrada
                    </a>
                </div>

                <div class="card-body p-5">
                    <!-- Mensaje éxito -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-5 d-flex align-items-center" role="alert"
                             style="background: rgba(107,142,35,0.1); color: #6B8E23;">
                            <i class="fas fa-check-circle fa-lg me-3"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Tabla responsive -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" style="border-collapse: separate; border-spacing: 0 0.75rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 fw-semibold text-muted" style="border-top-left-radius: 12px;">Imagen</th>
                                    <th class="py-3 fw-semibold text-muted">Título</th>
                                    <th class="py-3 fw-semibold text-muted">Fecha</th>
                                    <th class="py-3 fw-semibold text-muted">Categoría</th>
                                    <th class="py-3 fw-semibold text-muted text-end pe-4" style="border-top-right-radius: 12px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posts as $post)
                                    <tr class="bg-white shadow-sm rounded-3 transition-all" 
                                        style="transition: all 0.3s ease;" 
                                        onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 30px rgba(139,111,71,0.12)'"
                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 10px rgba(0,0,0,0.05)'">
                                        <td class="ps-4 py-3">
                                            @if($post->image)
                                                <img src="{{ asset('storage/' . $post->image) }}" 
                                                     alt="{{ $post->title }}" 
                                                     width="110" height="110" 
                                                     class="rounded-3 object-cover shadow-sm" 
                                                     style="border: 2px solid #e0d9cc;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center bg-light rounded-3" 
                                                     style="width: 110px; height: 110px; border: 2px dashed #d0c8b8;">
                                                    <i class="fas fa-camera text-muted fa-3x"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-3 fw-medium">{{ Str::limit($post->title, 60) }}</td>
                                        <td class="py-3">{{ $post->date ? $post->date->format('d/m/Y') : '—' }}</td>
                                        <td class="py-3">
                                            <span class="badge rounded-pill px-4 py-2 fw-semibold fs-6 bg-primary text-white">
                                                {{ $post->category ?? 'General' }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-end pe-4">
                                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                                <a href="{{ route('admin.blog.edit', $post->id) }}" 
                                                   class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-medium hover-lift">
                                                    <i class="fas fa-edit me-1"></i> Editar
                                                </a>

                                                <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger rounded-pill px-4 fw-medium"
                                                            onclick="return confirm('¿Seguro que quieres eliminar esta entrada del blog?')">
                                                        <i class="fas fa-trash-alt me-1"></i> Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted fs-5">
                                            <i class="fas fa-blog fa-5x mb-3 text-muted opacity-50"></i><br>
                                            No hay entradas de blog aún.<br>
                                            <a href="{{ route('admin.blog.create') }}" class="text-primary fw-medium">¡Crea tu primera entrada ahora!</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación (si usas paginate en el controlador) -->
                    @if($posts->hasPages())
                        <div class="d-flex justify-content-center mt-5">
                            {{ $posts->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos adicionales -->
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
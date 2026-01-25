@extends('layouts.app')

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
                            Reservas Recibidas
                        </h4>
                        <p class="text-muted mb-0" style="font-size: 1rem;">
                            Total: <span class="fw-bold" style="color: #8B6F47;">{{ $reservations->count() }}</span>
                        </p>
                    </div>
                 <div class="d-flex gap-3 flex-wrap">
    <!-- Botón Filtrar (puedes dejarlo como placeholder o implementar modal después) -->
    <button class="btn btn-outline-secondary rounded-pill px-4 fw-medium hover-lift" 
            data-bs-toggle="modal" data-bs-target="#filterModal">
        <i class="fas fa-filter me-2"></i> Filtrar
    </button>

    <!-- Exportar CSV -->
    <a href="{{ route('admin.reservations.export.csv') }}" 
       class="btn btn-outline-primary rounded-pill px-4 fw-medium hover-lift">
        <i class="fas fa-download me-2"></i> Exportar CSV
    </a>

    <!-- Exportar PDF -->
    <a href="{{ route('admin.reservations.export.pdf') }}" 
       class="btn btn-outline-success rounded-pill px-4 fw-medium hover-lift">
        <i class="fas fa-file-pdf me-2"></i> Exportar PDF
    </a>
</div>
                </div>

                <div class="card-body p-5">
                    <!-- Mensaje éxito (si cambias estado) -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-5 d-flex align-items-center" role="alert"
                             style="background: rgba(107,142,35,0.1); color: #6B8E23;">
                            <i class="fas fa-check-circle fa-lg me-3"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Tabla -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" style="border-collapse: separate; border-spacing: 0 0.75rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 fw-semibold text-muted" style="border-top-left-radius: 12px;">Fecha</th>
                                    <th class="py-3 fw-semibold text-muted">Nombre</th>
                                    <th class="py-3 fw-semibold text-muted">Email</th>
                                    <th class="py-3 fw-semibold text-muted text-center">Personas</th>
                                    <th class="py-3 fw-semibold text-muted">Paquete</th>
                                    <th class="py-3 fw-semibold text-muted">Estado</th>
                                    <th class="py-3 fw-semibold text-muted text-end pe-4" style="border-top-right-radius: 12px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservations as $res)
                                    <tr class="bg-white shadow-sm rounded-3 transition-all hover-lift" 
                                        style="transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);">
                                        <td class="ps-4 py-3">{{ $res->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="py-3 fw-medium">{{ $res->name }}</td>
                                        <td class="py-3">{{ $res->email }}</td>
                                        <td class="py-3 text-center font-bold">{{ $res->people }}</td>
                                        <td class="py-3">
                                            {{ $res->package ?: 'Personalizado' }}
                                        </td>
                                        <td class="py-3">
                                            <form action="{{ route('admin.reservations.updateStatus', $res->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm rounded-pill fw-medium"
                                                        style="width: auto; min-width: 140px; background-color: 
                                                            {{ $res->status == 'pendiente' ? '#fff3cd' : 
                                                               ($res->status == 'confirmada' ? '#d4edda' : '#f0e9e1') }}; 
                                                            border-color: 
                                                            {{ $res->status == 'pendiente' ? '#ffecb3' : 
                                                               ($res->status == 'confirmada' ? '#c3e6cb' : '#d8d2c9') }};">
                                                    <option value="pendiente" {{ $res->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                                    <option value="confirmada" {{ $res->status == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                                                    <option value="cancelada" {{ $res->status == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="py-3 text-end pe-4">
                                            <a href="{{ route('admin.reservations.show', $res->id) }}" 
                                               class="btn btn-sm rounded-pill px-4 fw-medium hover-lift"
                                               style="border: 1px solid #8B6F47; color: #8B6F47; background: transparent;">
                                                <i class="fas fa-eye me-1"></i> Ver
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted fs-5">
                                            <i class="fas fa-calendar-times fa-5x mb-3 text-muted opacity-50"></i><br>
                                            No hay reservas recibidas aún.<br>
                                            <small>Las nuevas reservas aparecerán aquí automáticamente</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($reservations->hasPages())
                        <div class="d-flex justify-content-center mt-5">
                            {{ $reservations->links('pagination::bootstrap-5') }}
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
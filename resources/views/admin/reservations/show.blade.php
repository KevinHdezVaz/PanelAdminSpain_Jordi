@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            <!-- Card principal -->
            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" 
                 style="background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(139,111,71,0.12);">

                <!-- Header -->
                <div class="card-header bg-gradient border-0 py-5 px-5 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background: linear-gradient(90deg, #f8f5f2, #f0e9e1);">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark" style="font-size: 1.9rem; letter-spacing: -0.5px;">
                            Detalle de Reserva
                        </h4>
                        <p class="text-muted mb-0" style="font-size: 1.1rem;">
                            {{ $reservation->name }} <span class="text-[#8B6F47] fw-bold">· {{ $reservation->created_at->format('d/m/Y H:i') }}</span>
                        </p>
                    </div>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('admin.reservations.index') }}" 
                           class="btn btn-outline-secondary rounded-pill px-4 fw-medium hover-lift">
                            <i class="fas fa-arrow-left me-2"></i> Volver a reservas
                        </a>
                    </div>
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

                    <div class="row g-5">
                        <!-- Información del Cliente -->
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="bg-light p-5 rounded-4 shadow-sm border border-[#e0d9cc]">
                                <h5 class="text-[#8B6F47] fw-bold mb-4 d-flex align-items-center">
                                    <i class="fas fa-user-circle me-3 fa-2x"></i>
                                    Información del Cliente
                                </h5>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Fecha de envío</p>
                                        <p class="fw-medium">{{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Nombre</p>
                                        <p class="fw-medium">{{ $reservation->name }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Email</p>
                                        <p class="fw-medium"><a href="mailto:{{ $reservation->email }}" class="text-[#8B6F47] hover:underline">{{ $reservation->email }}</a></p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Teléfono</p>
                                        <p class="fw-medium"><a href="tel:{{ $reservation->phone }}" class="text-[#8B6F47] hover:underline">{{ $reservation->phone }}</a></p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Número de personas</p>
                                        <p class="fw-medium">{{ $reservation->people }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1 text-muted small">Paquete interesado</p>
                                        <p class="fw-medium">{{ $reservation->package ?: 'Personalizado / A medida' }}</p>
                                    </div>
                                    <div class="col-12">
                                        <p class="mb-1 text-muted small">Fechas aproximadas</p>
                                        <p class="fw-medium">{{ $reservation->dates ?: 'Flexibles / A convenir' }}</p>
                                    </div>
                                    <div class="col-12">
                                        <p class="mb-1 text-muted small">Estado actual</p>
                                        <span class="badge rounded-pill px-4 py-2 fs-6 fw-bold"
                                              style="background: {{ $reservation->status == 'pendiente' ? '#fff3cd' : ($reservation->status == 'confirmada' ? '#d4edda' : '#f8d7da') }}; 
                                                     color: {{ $reservation->status == 'pendiente' ? '#8B6F47' : ($reservation->status == 'confirmada' ? '#6B8E23' : '#dc3545') }};">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Cambiar estado rápido -->
                                <div class="mt-4">
                                    <form action="{{ route('admin.reservations.updateStatus', $reservation->id) }}" method="POST" class="d-flex align-items-center gap-3">
                                        @csrf
                                        <label class="fw-medium text-muted small mb-0">Cambiar estado:</label>
                                        <select name="status" onchange="this.form.submit()" class="form-select form-select-lg rounded-pill fw-medium w-auto"
                                                style="min-width: 160px;">
                                            <option value="pendiente" {{ $reservation->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                            <option value="confirmada" {{ $reservation->status == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                                            <option value="cancelada" {{ $reservation->status == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                        </select>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje del Cliente -->
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="bg-light p-5 rounded-4 shadow-sm border border-[#e0d9cc] h-100">
                                <h5 class="text-[#8B6F47] fw-bold mb-4 d-flex align-items-center">
                                    <i class="fas fa-comment-dots me-3 fa-2x"></i>
                                    Mensaje del Cliente
                                </h5>
                                @if($reservation->message)
                                    <div class="bg-white p-4 rounded-3 shadow-sm">
                                        <p class="text-gray-800 leading-relaxed whitespace-pre-line">
                                            {!! nl2br(e($reservation->message)) !!}
                                        </p>
                                    </div>
                                @else
                                    <p class="text-muted fst-italic text-center py-4">
                                        No dejó mensaje adicional.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Acciones finales -->
                    <div class="mt-5 text-center d-flex justify-content-center gap-4 flex-wrap">
                        <a href="mailto:{{ $reservation->email }}?subject=Reserva Gravel Empordà 360º - {{ $reservation->name }}"
                           class="btn btn-lg fw-bold text-white rounded-pill px-5 py-3 shadow-lg hover-lift"
                           style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.3s ease;">
                            <i class="fas fa-envelope me-2"></i> Responder por Email
                        </a>

                        <form action="{{ route('admin.reservations.destroy', $reservation->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-lg btn-outline-danger rounded-pill px-5 py-3 hover-lift"
                                    onclick="return confirm('¿Eliminar esta reserva permanentemente?')">
                                <i class="fas fa-trash-alt me-2"></i> Eliminar Reserva
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos hover -->
<style>
    .hover-lift:hover {
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 20px 40px rgba(139, 111, 71, 0.25) !important;
    }
</style>
@endsection
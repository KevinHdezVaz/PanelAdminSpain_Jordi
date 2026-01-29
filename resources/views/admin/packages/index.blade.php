@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 py-lg-6" style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11 col-xxl-10">

            <div class="card border-0 shadow-xl rounded-4 overflow-hidden" style="background: white; border-radius: 28px; box-shadow: 0 25px 70px rgba(139,111,71,0.10);">

                <div class="card-header bg-gradient border-0 py-6 px-5 px-lg-6 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark" style="font-size: 2.1rem; letter-spacing: -0.6px;">
                            Gestión de Paquetes Gravel
                        </h4>
                        <p class="text-muted mb-0 fs-5 fw-light">
                            Paquetes multi-día premium para el Empordà
                        </p>
                    </div>
                    <a href="{{ route('admin.packages.create') }}"
                       class="btn btn-lg fw-bold text-white rounded-pill px-5 py-3 shadow-sm hover-lift"
                       style="background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); transition: all 0.35s ease;">
                        <i class="fas fa-plus me-2"></i> Nuevo Paquete
                    </a>
                </div>

                <div class="card-body p-5 p-lg-6">

                    @if (session('success'))
                    <div class="alert alert-success border-0 rounded-3 mb-6 d-flex align-items-center" role="alert" style="background: rgba(107,142,35,0.1); color: #6B8E23;">
                        <i class="fas fa-check-circle fa-2x me-4"></i>
                        {{ session('success') }}
                    </div>
                    @endif

                    @if ($packages->isEmpty())
                    <div class="text-center py-10">
                        <i class="fas fa-suitcase-rolling fa-6x text-muted opacity-50 mb-4"></i>
                        <h5 class="text-muted fw-light mb-3">Aún no hay paquetes creados</h5>
                        <a href="{{ route('admin.packages.create') }}" class="btn btn-outline-earth-brown btn-lg px-5">
                            Crear tu primer paquete ahora
                        </a>
                    </div>
                    @else
                    <div class="row g-4 g-lg-5">
                        @foreach ($packages as $package)
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 transition-all hover-lift"
                                 style="transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);">
                                <!-- Imagen -->
                                <div class="position-relative">
                                    @if ($package->image)
                                    <img src="{{ asset('storage/' . $package->image) }}"
                                         alt="{{ $package->name }}"
                                         class="card-img-top object-cover"
                                         style="height: 220px;">
                                    @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                        <i class="fas fa-suitcase-rolling fa-5x text-muted opacity-50"></i>
                                    </div>
                                    @endif

                                    @if ($package->is_popular)
                                    <span class="position-absolute top-0 start-0 m-4 badge bg-gradient-to-r from-earth-green to-green-600 text-white px-4 py-2 rounded-pill shadow-lg fs-6">
                                        <i class="fas fa-star me-1"></i> Popular
                                    </span>
                                    @endif
                                </div>

                                <!-- Contenido -->
                                <div class="card-body p-5 d-flex flex-column">
                                    <h5 class="card-title fw-bold text-dark mb-3" style="font-size: 1.5rem;">
                                        {{ $package->name }}
                                    </h5>

                                    <div class="d-flex align-items-center gap-4 mb-4 text-muted">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fas fa-calendar-days text-earth-brown"></i>
                                            <span>{{ $package->days }} días</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fas fa-bed text-earth-brown"></i>
                                            <span>{{ $package->nights }} noches</span>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <span class="fs-4 fw-black text-earth-brown">
                                            {{ number_format($package->price, 2) }} €
                                        </span>
                                        <small class="text-muted ms-2">por persona</small>
                                    </div>

                                    <!-- Botones -->
                                    <div class="mt-auto d-flex gap-3">
                                        <a href="{{ route('admin.packages.edit', $package->id) }}"
                                           class="btn btn-outline-primary flex-fill rounded-pill py-3">
                                            <i class="fas fa-edit me-2"></i> Editar
                                        </a>

                                        <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-outline-danger flex-fill rounded-pill py-3"
                                                    onclick="return confirm('¿Seguro que quieres eliminar {{ $package->name }}?')">
                                                <i class="fas fa-trash-alt me-2"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-center mt-6">
                        {{ $packages->links('pagination::bootstrap-5') }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.transition-all {
    transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.hover-lift:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 25px 60px rgba(139, 111, 71, 0.25) !important;
}
</style>
@endsection
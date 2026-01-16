@extends('layouts.app')

@section('content')
    @include('layouts.navbars.auth.sidebar')

    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 overflow-auto" style="background: #fafafa;">
        <div class="container-fluid py-4">
            <!-- Header con saludo y fecha -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3 mb-md-0">
                            <h1 class="font-weight-bolder mb-1" style="color: #000; font-size: 2.5rem;">
                                👋 Bienvenido, {{ $admin->name }}
                            </h1>
                            <p class="text-muted mb-0" style="font-size: 0.95rem;">
                                {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                            </p>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xl me-4" style="background: #8B6F47; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <span class="text-white font-weight-bold" style="font-size: 1.5rem;">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjetas de estadísticas -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="background: #e8f4e8; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-route" style="color: #6B8E23; font-size: 1.2rem;"></i>
                                </div>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="color: #000; font-size: 2rem;">
                                {{ number_format($stats['total_routes']) }}
                            </h3>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Rutas Ciclistas</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="background: #f0e6d9; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-box-open" style="color: #8B6F47; font-size: 1.2rem;"></i>
                                </div>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="color: #000; font-size: 2rem;">
                                {{ number_format($stats['total_packages']) }}
                            </h3>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Paquetes</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="background: #e6f0ff; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-blog" style="color: #3b82f6; font-size: 1.2rem;"></i>
                                </div>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="color: #000; font-size: 2rem;">
                                {{ number_format($stats['total_blog_posts']) }}
                            </h3>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Entradas de Blog</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="background: #fff3cd; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-envelope-open-text" style="color: #f59e0b; font-size: 1.2rem;"></i>
                                </div>
                                <span class="badge bg-danger" style="font-size: 0.7rem; padding: 4px 8px;">
                                    {{ $stats['pending_reservations'] }} pendientes
                                </span>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="color: #000; font-size: 2rem;">
                                {{ number_format($stats['total_reservations']) }}
                            </h3>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Reservas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Accesos rápidos -->
            <div class="row">
                <div class="col-12">
                    <h2 class="font-weight-bolder mb-4" style="color: #000; font-size: 1.6rem;">Accesos Rápidos</h2>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('admin.routes.index') }}" style="text-decoration: none;">
                        <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div style="background: #e8f4e8; width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-right: 16px;">
                                            <i class="fas fa-route" style="color: #6B8E23; font-size: 1.4rem;"></i>
                                        </div>
                                        <div>
                                            <h6 class="font-weight-bold mb-1" style="color: #000; font-size: 1.05rem;">Rutas Ciclistas</h6>
                                            <p class="text-muted mb-0" style="font-size: 0.8rem;">Gestionar las {{ $stats['total_routes'] }} rutas</p>
                                        </div>
                                    </div>
                                    <i class="fas fa-arrow-right" style="color: #6B8E23; font-size: 1.2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('admin.packages.index') }}" style="text-decoration: none;">
                        <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div style="background: #f0e6d9; width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-right: 16px;">
                                            <i class="fas fa-box-open" style="color: #8B6F47; font-size: 1.4rem;"></i>
                                        </div>
                                        <div>
                                            <h6 class="font-weight-bold mb-1" style="color: #000; font-size: 1.05rem;">Paquetes</h6>
                                            <p class="text-muted mb-0" style="font-size: 0.8rem;">{{ $stats['total_packages'] }} paquetes disponibles</p>
                                        </div>
                                    </div>
                                    <i class="fas fa-arrow-right" style="color: #8B6F47; font-size: 1.2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('admin.blog.index') }}" style="text-decoration: none;">
                        <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div style="background: #e6f0ff; width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-right: 16px;">
                                            <i class="fas fa-blog" style="color: #3b82f6; font-size: 1.4rem;"></i>
                                        </div>
                                        <div>
                                            <h6 class="font-weight-bold mb-1" style="color: #000; font-size: 1.05rem;">Blog</h6>
                                            <p class="text-muted mb-0" style="font-size: 0.8rem;">{{ $stats['total_blog_posts'] }} entradas publicadas</p>
                                        </div>
                                    </div>
                                    <i class="fas fa-arrow-right" style="color: #3b82f6; font-size: 1.2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('admin.reservations.index') }}" style="text-decoration: none;">
                        <div class="card border-0 h-100" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div style="background: #fff3cd; width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-right: 16px;">
                                            <i class="fas fa-envelope-open-text" style="color: #f59e0b; font-size: 1.4rem;"></i>
                                        </div>
                                        <div>
                                            <h6 class="font-weight-bold mb-1" style="color: #000; font-size: 1.05rem;">Reservas</h6>
                                            <p class="text-muted mb-0" style="font-size: 0.8rem;">
                                                {{ $stats['total_reservations'] }} totales
                                                @if($stats['pending_reservations'] > 0)
                                                    <span class="text-danger">({{ $stats['pending_reservations'] }} pendientes)</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <i class="fas fa-arrow-right" style="color: #f59e0b; font-size: 1.2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </main>
@endsection
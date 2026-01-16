@extends('layouts.app')

@section('content')
    @include('layouts.navbars.auth.sidebar')

    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 overflow-auto" style="background: #fafafa;">

        <div class="container-fluid py-4">

            {{-- Título --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="font-weight-bolder mb-0" style="color: #000; font-size: 2rem;">Usuarios</h1>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">Gestiona todos los usuarios del sistema</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm" style="background: #000; color: white; border-radius: 10px;">
                            <i class="ni ni-tv-2 me-1"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-dismissible fade show mb-4" role="alert" style="background: #d1f4e0; border: none; border-radius: 12px; color: #000;">
                    <span class="alert-text">✅ {{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-dismissible fade show mb-4" role="alert" style="background: #ffe4e6; border: none; border-radius: 12px; color: #000;">
                    <span class="alert-text">❌ {{ session('error') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Perfiles Financieros de Usuarios --}}
            <div class="row mb-2">
                <div class="col-12">
                    <h6 class="text-uppercase text-muted mb-1" style="font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px;">
                        💰 PERFILES FINANCIEROS
                    </h6>
                    <p class="text-muted mb-3" style="font-size: 0.85rem;">
                        Clasificación de usuarios según su comportamiento de ahorro
                    </p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; box-shadow: 0 4px 12px rgba(16,185,129,0.3);">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="ni ni-chart-pie-35" style="font-size: 24px;"></i>
                                </div>
                                <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600;">
                                    {{ round($userProfiles['savers_avg'], 1) }}% avg
                                </span>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="font-size: 2rem;">{{ $userProfiles['savers'] }}</h3>
                            <p class="mb-0" style="font-size: 0.85rem; opacity: 0.9;">Ahorradores</p>
                            <p class="mb-0 mt-1" style="font-size: 0.7rem; opacity: 0.7;">Ahorro > 30%</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; box-shadow: 0 4px 12px rgba(59,130,246,0.3);">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="ni ni-money-coins" style="font-size: 24px;"></i>
                                </div>
                                <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600;">
                                    {{ round($userProfiles['balanced_avg'], 1) }}% avg
                                </span>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="font-size: 2rem;">{{ $userProfiles['balanced'] }}</h3>
                            <p class="mb-0" style="font-size: 0.85rem; opacity: 0.9;">Equilibrados</p>
                            <p class="mb-0 mt-1" style="font-size: 0.7rem; opacity: 0.7;">Ahorro 10-30%</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 16px; box-shadow: 0 4px 12px rgba(245,158,11,0.3);">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="ni ni-cart" style="font-size: 24px;"></i>
                                </div>
                                <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600;">
                                    {{ round($userProfiles['spenders_avg'], 1) }}% avg
                                </span>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="font-size: 2rem;">{{ $userProfiles['spenders'] }}</h3>
                            <p class="mb-0" style="font-size: 0.85rem; opacity: 0.9;">Gastadores</p>
                            <p class="mb-0 mt-1" style="font-size: 0.7rem; opacity: 0.7;">Ahorro 0-10%</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 16px; box-shadow: 0 4px 12px rgba(239,68,68,0.3);">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="ni ni-alert-circle-exc" style="font-size: 24px;"></i>
                                </div>
                                <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600;">
                                    {{ round($userProfiles['at_risk_avg'], 1) }}% avg
                                </span>
                            </div>
                            <h3 class="font-weight-bolder mb-1" style="font-size: 2rem;">{{ $userProfiles['at_risk'] }}</h3>
                            <p class="mb-0" style="font-size: 0.85rem; opacity: 0.9;">En Riesgo</p>
                            <p class="mb-0 mt-1" style="font-size: 0.7rem; opacity: 0.7;">Ahorro negativo</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Búsqueda --}}
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card border-0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div class="card-body p-3">
                            <form action="{{ route('admin.usuarios.index') }}" method="GET">
                                <div class="input-group" style="border: 1px solid #e5e5e5; border-radius: 12px; overflow: hidden;">
                                    <span class="input-group-text bg-transparent border-0">
                                        <i class="fas fa-search" style="color: #999;"></i>
                                    </span>
                                    <input type="text" class="form-control border-0 shadow-none" name="search" placeholder="Buscar por nombre o email..." value="{{ request('search') }}" style="font-size: 0.9rem;">
                                    <button type="submit" class="btn border-0" style="background: #000; color: white; padding: 0 24px; font-size: 0.9rem;">
                                        Buscar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lista de Usuarios --}}
            <div class="row">
                <div class="col-12">
                    @forelse($users as $user)
                        <div class="card border-0 mb-3" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-5">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-lg rounded-circle me-3" style="background: #000;">
                                                <span class="text-white font-weight-bold" style="font-size: 1.2rem;">{{ substr($user->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 font-weight-bold" style="color: #000; font-size: 1rem;">{{ $user->name }}</h6>
                                                <p class="mb-0 text-muted" style="font-size: 0.85rem;">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-center">
                                        @if(isset($user->subscription_status))
                                            @if($user->subscription_status == 'active')
                                                <span class="badge" style="background: #d1f4e0; color: #10b981; border-radius: 8px; padding: 8px 16px; font-size: 0.8rem; font-weight: 600;">
                                                    ✓ Activo
                                                </span>
                                            @elseif($user->subscription_status == 'paused')
                                                <span class="badge" style="background: #fef3c7; color: #f59e0b; border-radius: 8px; padding: 8px 16px; font-size: 0.8rem; font-weight: 600;">
                                                    ⏸ Pausado
                                                </span>
                                            @elseif($user->subscription_status == 'completed')
                                                <span class="badge" style="background: #e8f4ff; color: #3b82f6; border-radius: 8px; padding: 8px 16px; font-size: 0.8rem; font-weight: 600;">
                                                    ✓ Completado
                                                </span>
                                            @else
                                                <span class="badge" style="background: #f5f5f5; color: #666; border-radius: 8px; padding: 8px 16px; font-size: 0.8rem; font-weight: 600;">
                                                    ○ {{ ucfirst($user->subscription_status) }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge" style="background: #f5f5f5; color: #666; border-radius: 8px; padding: 8px 16px; font-size: 0.8rem; font-weight: 600;">
                                                ○ Sin plan
                                            </span>
                                        @endif
                                    </div>

                                    <div class="col-md-2 text-center">
                                        <p class="mb-0 text-muted" style="font-size: 0.85rem;">
                                            <i class="ni ni-calendar-grid-58 me-1"></i>
                                            {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}
                                        </p>
                                    </div>

                                    <div class="col-md-2 text-end">
                                        <a href="{{ route('admin.usuarios.show', $user->id) }}" class="btn btn-sm" style="background: #000; color: white; border-radius: 10px; padding: 8px 20px; font-size: 0.85rem;">
                                            <i class="fas fa-eye me-1"></i> Ver
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <div class="card-body text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-users" style="font-size: 4rem; color: #e5e5e5;"></i>
                                </div>
                                <h6 class="font-weight-bold mb-2" style="color: #000;">No se encontraron usuarios</h6>
                                <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                    No hay usuarios que coincidan con tu búsqueda
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Paginación --}}
            @if($users->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-center">
                            {{ $users->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </main>
@endsection

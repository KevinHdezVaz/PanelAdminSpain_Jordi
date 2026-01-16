@extends('layouts.app')

@section('content')
    @include('layouts.navbars.auth.sidebar')

    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 overflow-auto" style="background: #fafafa;">

        <div class="container-fluid py-4">

            {{-- Header con botón volver --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="font-weight-bolder mb-0" style="color: #000; font-size: 2rem;">{{ $user->name }}</h1>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">Dashboard completo del usuario</p>
                        </div>
                        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-sm" style="background: #f5f5f5; color: #000; border-radius: 10px; border: 1px solid #e5e5e5;">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>
            </div>

            {{-- Perfil Financiero Destacado --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0" style="background: linear-gradient(135deg, {{ $profileColor }} 0%, {{ $profileColor }}dd 100%); border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                        <i class="ni {{ $profileIcon }} text-white" style="font-size: 2.5rem;"></i>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white mb-1" style="font-size: 0.8rem; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Perfil Financiero</h6>
                                    <h3 class="text-white font-weight-bolder mb-0" style="font-size: 2rem;">{{ $userProfile }}</h3>
                                </div>
                                <div class="col-md-2 text-center">
                                    <h6 class="text-white mb-1" style="font-size: 0.8rem; opacity: 0.9;">Tasa de Ahorro</h6>
                                    <h3 class="text-white font-weight-bolder mb-0">{{ round($savingsRate, 1) }}%</h3>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white mb-2" style="font-size: 0.8rem; opacity: 0.9;">Progreso</h6>
                                    <div style="background: rgba(255,255,255,0.2); height: 12px; border-radius: 10px; overflow: hidden;">
                                        <div style="background: white; height: 100%; width: {{ min($savingsRate, 100) }}%; border-radius: 10px;"></div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-center">
                                    <h6 class="text-white mb-1" style="font-size: 0.8rem; opacity: 0.9;">Mejor que</h6>
                                    <h3 class="text-white font-weight-bolder mb-0">{{ $betterThan }}%</h3>
                                    <p class="text-white mb-0" style="font-size: 0.7rem; opacity: 0.7;">de usuarios</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Resumen Financiero --}}
            <div class="row mb-2">
                <div class="col-12">
                    <h6 class="text-uppercase text-muted mb-1" style="font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px;">
                        💰 RESUMEN FINANCIERO (últimos 90 días)
                    </h6>
                    <p class="text-muted mb-3" style="font-size: 0.85rem;">Movimientos y balance del usuario</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border-top: 4px solid #10b981;">
                        <div class="card-body p-4 text-center">
                            <div style="width: 60px; height: 60px; background: #d1f4e0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                                <i class="ni ni-money-coins" style="font-size: 1.5rem; color: #10b981;"></i>
                            </div>
                            <h4 class="font-weight-bolder mb-1" style="color: #10b981;">{{ number_format($financialSummary->total_income, 0, ',', '.') }}€</h4>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Total Ingresos</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border-top: 4px solid #ef4444;">
                        <div class="card-body p-4 text-center">
                            <div style="width: 60px; height: 60px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                                <i class="ni ni-cart" style="font-size: 1.5rem; color: #ef4444;"></i>
                            </div>
                            <h4 class="font-weight-bolder mb-1" style="color: #ef4444;">{{ number_format($financialSummary->total_expenses, 0, ',', '.') }}€</h4>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Total Gastos</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border-top: 4px solid #3b82f6;">
                        <div class="card-body p-4 text-center">
                            <div style="width: 60px; height: 60px; background: #dbeafe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                                <i class="ni ni-chart-bar-32" style="font-size: 1.5rem; color: #3b82f6;"></i>
                            </div>
                            <h4 class="font-weight-bolder mb-1" style="color: {{ $savings >= 0 ? '#10b981' : '#ef4444' }};">{{ number_format($savings, 0, ',', '.') }}€</h4>
                            <p class="mb-0 text-muted" style="font-size: 0.85rem;">Ahorro Neto</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0" style="background: #000000; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.15);">
                        <div class="card-body p-4 text-center">
                            <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                                <i class="ni ni-credit-card text-white" style="font-size: 1.5rem;"></i>
                            </div>
                            <h4 class="font-weight-bolder mb-1 text-white">{{ number_format($currentBalance, 0, ',', '.') }}€</h4>
                            <p class="mb-0 text-white" style="font-size: 0.85rem; opacity: 0.7;">Balance Actual</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Columna Izquierda --}}
                <div class="col-lg-4 mb-4">
                    {{-- Información Personal --}}
                    <div class="card border-0 mb-3" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="avatar avatar-xxl rounded-circle mx-auto mb-3" style="background: #000; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-white font-weight-bold" style="font-size: 2.5rem;">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                                <h5 class="mb-1 font-weight-bold" style="color: #000;">{{ $user->name }}</h5>
                                <p class="text-muted mb-0" style="font-size: 0.85rem;">{{ $user->email }}</p>
                            </div>

                            <hr style="border-color: #f0f0f0;">

                            <div class="mt-3">
                                <div class="mb-3">
                                    <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Teléfono</p>
                                    <p class="mb-0 font-weight-bold" style="color: #000;">{{ $user->phone ?? $user->profile_phone ?? 'No disponible' }}</p>
                                </div>
                                <div class="mb-3">
                                    <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">País</p>
                                    <p class="mb-0 font-weight-bold" style="color: #000;">{{ $user->country ?? 'No disponible' }}</p>
                                </div>
                                <div class="mb-3">
                                    <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Proveedor</p>
                                    <span class="badge" style="background: #e8f4ff; color: #3b82f6; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem;">
                                        {{ ucfirst($user->auth_provider) }}
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Registro</p>
                                    <p class="mb-0 font-weight-bold" style="color: #000;">{{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="mb-3">
                                    <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">2FA</p>
                                    @if($user->two_factor_enabled)
                                        <span class="badge" style="background: #d1f4e0; color: #10b981; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem;">
                                            ✓ Activado
                                        </span>
                                    @else
                                        <span class="badge" style="background: #f5f5f5; color: #666; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem;">
                                            ○ Desactivado
                                        </span>
                                    @endif
                                </div>
                                <div class="mb-0">
                                    <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Biométrica</p>
                                    @if($user->biometric_enabled)
                                        <span class="badge" style="background: #d1f4e0; color: #10b981; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem;">
                                            ✓ Activado
                                        </span>
                                    @else
                                        <span class="badge" style="background: #f5f5f5; color: #666; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem;">
                                            ○ Desactivado
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actividad Reciente --}}
                    <div class="card border-0 mb-3" style="background: #000000; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.15);">
                        <div class="card-body p-4">
                            <h6 class="font-weight-bold mb-3 text-white" style="font-size: 1rem;">📱 Actividad en la App</h6>

                            <div class="mb-3">
                                <div style="background: rgba(255,255,255,0.05); padding: 16px; border-radius: 12px;">
                                    <div class="row text-center">
                                        <div class="col-6 mb-3">
                                            <h4 class="text-white font-weight-bolder mb-0">{{ $totalSessions }}</h4>
                                            <p class="text-white mb-0" style="font-size: 0.7rem; opacity: 0.7;">Sesiones</p>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <h4 class="text-white font-weight-bolder mb-0">{{ round($avgSessionTime / 60, 1) }} min</h4>
                                            <p class="text-white mb-0" style="font-size: 0.7rem; opacity: 0.7;">Tiempo Prom.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($recentSessions->count() > 0)
                                <h6 class="text-white mb-2" style="font-size: 0.8rem; opacity: 0.7;">Últimas Sesiones</h6>
                                @foreach($recentSessions as $session)
                                    <div class="mb-2 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-white" style="font-size: 0.85rem;">
                                                <i class="ni ni-mobile-button me-1" style="font-size: 0.7rem;"></i>
                                                {{ ucfirst($session->platform) }}
                                            </span>
                                            <span class="text-white" style="font-size: 0.75rem; opacity: 0.7;">
                                                {{ \Carbon\Carbon::parse($session->session_start)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-white text-center mb-0" style="font-size: 0.85rem; opacity: 0.5;">Sin sesiones recientes</p>
                            @endif
                        </div>
                    </div>

                    {{-- Pantallas Más Visitadas --}}
                    @if($topScreens->count() > 0)
                        <div class="card border-0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <div class="card-body p-4">
                                <h6 class="font-weight-bold mb-3" style="color: #000; font-size: 1rem;">🎯 Pantallas Favoritas</h6>
                                @foreach($topScreens as $screen)
                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span style="font-size: 0.85rem; color: #000;">{{ ucfirst(str_replace('_', ' ', $screen->screen_name)) }}</span>
                                            <span class="font-weight-bold" style="font-size: 0.85rem; color: #000;">{{ $screen->views }}</span>
                                        </div>
                                        <div style="background: #f0f0f0; height: 6px; border-radius: 10px; overflow: hidden;">
                                            <div style="background: #3b82f6; height: 100%; width: {{ ($screen->views / $topScreens->max('views')) * 100 }}%; border-radius: 10px;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Columna Derecha --}}
                <div class="col-lg-8 mb-4">
                    {{-- Plan Financiero --}}
                    @if($user->subscription_status)
                        <div class="card border-0 mb-3" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <div class="card-body p-4">
                                <h6 class="font-weight-bold mb-3" style="color: #000;">💼 Plan Financiero</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase;">Estado</p>
                                        @if($user->subscription_status == 'active')
                                            <span class="badge" style="background: #d1f4e0; color: #10b981; border-radius: 8px; padding: 8px 16px; font-size: 0.85rem; font-weight: 600;">
                                                ✓ Activo
                                            </span>
                                        @elseif($user->subscription_status == 'paused')
                                            <span class="badge" style="background: #fef3c7; color: #f59e0b; border-radius: 8px; padding: 8px 16px; font-size: 0.85rem; font-weight: 600;">
                                                ⏸ Pausado
                                            </span>
                                        @elseif($user->subscription_status == 'completed')
                                            <span class="badge" style="background: #e8f4ff; color: #3b82f6; border-radius: 8px; padding: 8px 16px; font-size: 0.85rem; font-weight: 600;">
                                                ✓ Completado
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase;">Nombre del Plan</p>
                                        <h6 class="mb-0 font-weight-bold" style="color: #000;">{{ $user->plan_name ?? 'N/A' }}</h6>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase;">Tipo</p>
                                        <h6 class="mb-0 font-weight-bold" style="color: #000;">{{ ucfirst($user->plan_type ?? 'N/A') }}</h6>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase;">Compromiso Mensual</p>
                                        <h6 class="mb-0 font-weight-bold" style="color: #000;">{{ number_format($user->monthly_commitment ?? 0, 0, ',', '.') }}€</h6>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase;">Ahorro Esperado</p>
                                        <h6 class="mb-0 font-weight-bold" style="color: #10b981;">{{ number_format($user->expected_monthly_savings ?? 0, 0, ',', '.') }}€</h6>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <p class="text-muted mb-1" style="font-size: 0.75rem; text-transform: uppercase;">Finaliza</p>
                                        <h6 class="mb-0 font-weight-bold" style="color: #000;">{{ $user->subscription_end ? \Carbon\Carbon::parse($user->subscription_end)->format('d/m/Y') : 'N/A' }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Metas Activas --}}
                    <div class="card border-0 mb-3" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="font-weight-bold mb-0" style="color: #000;">🎯 Metas</h6>
                                <span class="badge" style="background: #e8f4ff; color: #3b82f6; border-radius: 8px; padding: 6px 12px; font-size: 0.75rem;">
                                    Total en metas: {{ number_format($totalInGoals, 0, ',', '.') }}€
                                </span>
                            </div>

                            @if($activeGoals->count() > 0)
                                @foreach($activeGoals->take(5) as $goal)
                                    <div class="mb-3 pb-3" style="border-bottom: 1px solid #f5f5f5;">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1 font-weight-bold" style="color: #000; font-size: 0.9rem;">{{ $goal->title }}</h6>
                                                <p class="mb-0 text-muted" style="font-size: 0.75rem;">{{ $goal->category }}</p>
                                            </div>
                                            <span class="badge" style="background: {{ $goal->status == 'completed' ? '#d1f4e0' : ($goal->status == 'active' ? '#e8f4ff' : '#fef3c7') }}; color: {{ $goal->status == 'completed' ? '#10b981' : ($goal->status == 'active' ? '#3b82f6' : '#f59e0b') }}; border-radius: 8px; padding: 4px 10px; font-size: 0.7rem;">
                                                {{ ucfirst($goal->status) }}
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span style="font-size: 0.75rem; color: #666;">{{ round($goal->progress_percentage, 1) }}%</span>
                                            <span style="font-size: 0.75rem; color: #666;">{{ number_format($goal->current_amount, 0, ',', '.') }}€ / {{ number_format($goal->target_amount, 0, ',', '.') }}€</span>
                                        </div>
                                        <div style="background: #f0f0f0; height: 8px; border-radius: 10px; overflow: hidden;">
                                            <div style="background: {{ $goal->progress_percentage >= 100 ? '#10b981' : '#3b82f6' }}; height: 100%; width: {{ min($goal->progress_percentage, 100) }}%; border-radius: 10px;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-3">
                                    <i class="ni ni-chart-bar-32" style="font-size: 3rem; color: #e5e5e5;"></i>
                                    <p class="text-muted mb-0 mt-2">Sin metas activas</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Gráfico: Gastos por Categoría --}}
                    {{-- Gráfico: Gastos por Categoría --}}
                    @if($categorySpending->count() > 0)
                        <div class="card border-0 mb-3" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <div class="card-body p-4">
                                <h6 class="font-weight-bold mb-3" style="color: #000;">📊 Top Categorías de Gasto</h6>
                                <div style="max-width: 400px; margin: 0 auto;">
                                    <canvas id="categoryChart" height="180"></canvas>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Gráfico: Evolución Mensual --}}
                    @if($monthlyEvolution->count() > 0)
                        <div class="card border-0 mb-3" style="background: #000000; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.15);">
                            <div class="card-body p-4">
                                <h6 class="font-weight-bold mb-3 text-white" style="font-size: 1rem;">📈 Evolución Ingresos vs Gastos</h6>
                                <canvas id="evolutionChart" height="180"></canvas>
                            </div>
                        </div>
                    @endif

                    {{-- Transacciones Recientes --}}
                    <div class="card border-0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <h6 class="font-weight-bold mb-3" style="color: #000;">💳 Transacciones Recientes</h6>
                            @if($transactions && count($transactions) > 0)
                                @foreach($transactions as $transaction)
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 1px solid #f5f5f5;">
                                        <div>
                                            <p class="mb-0 font-weight-bold" style="color: #000; font-size: 0.9rem;">{{ $transaction->merchant_name ?? 'Transacción' }}</p>
                                            <p class="mb-0 text-muted" style="font-size: 0.75rem;">
                                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                                                <span class="badge ms-1" style="background: #f0f0f0; color: #666; font-size: 0.7rem; padding: 2px 6px;">
                                                    {{ ucfirst($transaction->category ?? 'N/A') }}
                                                </span>
                                            </p>
                                        </div>
                                        <h6 class="mb-0 font-weight-bold" style="color: {{ $transaction->type == 'credit' ? '#10b981' : '#ef4444' }};">
                                            {{ $transaction->type == 'credit' ? '+' : '-' }}{{ number_format(abs($transaction->amount), 2, ',', '.') }}€
                                        </h6>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-3">
                                    <i class="ni ni-money-coins" style="font-size: 3rem; color: #e5e5e5;"></i>
                                    <p class="text-muted mb-0 mt-2">No hay transacciones registradas</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Botón Eliminar --}}
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card border-0" style="background: #ffe4e6; border-radius: 16px; box-shadow: none;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 font-weight-bold" style="color: #000;">⚠️ Zona de Peligro</h6>
                                    <p class="mb-0 text-muted" style="font-size: 0.85rem;">Esta acción es irreversible</p>
                                </div>
                                <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#deleteModal" style="background: #ef4444; color: white; border-radius: 10px; padding: 10px 24px;">
                                    <i class="fas fa-trash me-2"></i>Eliminar Usuario
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- Modal Eliminar --}}
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header border-0">
                    <h5 class="modal-title font-weight-bold">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">¿Estás seguro de que deseas eliminar a <strong>{{ $user->name }}</strong>? Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn" data-bs-dismiss="modal" style="background: #f5f5f5; color: #000; border-radius: 10px;">Cancelar</button>
                    <form action="{{ route('admin.usuarios.destroy', $user->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background: #ef4444; color: white; border-radius: 10px;">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>
    <script>
        // Gráfico de Categorías (Dona)
        @if($categorySpending->count() > 0)
        const categoryCtx = document.getElementById('categoryChart');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categorySpending->pluck('category_name')) !!},
                datasets: [{
                    data: {!! json_encode($categorySpending->pluck('total')) !!},
                    backgroundColor: [
                        '#ef4444',
                        '#f59e0b',
                        '#3b82f6',
                        '#10b981',
                        '#8b5cf6'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 10,
                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });
        @endif

        // Gráfico de Evolución (Líneas)
        @if($monthlyEvolution->count() > 0)
        const evolutionCtx = document.getElementById('evolutionChart');
        new Chart(evolutionCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyEvolution->pluck('month')) !!},
                datasets: [
                    {
                        label: 'Ingresos',
                        data: {!! json_encode($monthlyEvolution->pluck('income')) !!},
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3
                    },
                    {
                        label: 'Gastos',
                        data: {!! json_encode($monthlyEvolution->pluck('expenses')) !!},
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2,
                        pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#ffffff',
                            padding: 10,
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#ffffff',
                            font: {
                                size: 10
                            },
                            callback: function(value) {
                                return value.toLocaleString('es-ES') + '€';
                            }
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#ffffff',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    }
                }
            }
        });
        @endif
    </script>
@endsection

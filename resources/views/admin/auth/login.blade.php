@extends('layouts.user_type.guest')

@section('content')
<main class="main-content mt-0">
    <section>
        <div class="page-header min-vh-100" style="background: #fafafa;">
            <div class="container">
                <div class="row justify-content-center align-items-center min-vh-100">
                    <!-- Card de Login Centrado -->
                    <div class="col-xl-10 col-lg-11">
                        <div class="row" style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); overflow: hidden;">
                            <!-- Columna Izquierda - Formulario -->
                            <div class="col-lg-6 p-5">
                                <div class="mb-4">
                                    <h1 class="font-weight-bolder mb-2" style="color: #000; font-size: 2rem;">
                                        Gravel Empordà 360º
                                    </h1>
                                    <p class="text-muted mb-0" style="font-size: 0.95rem;">
                                        Panel Administrativo
                                    </p>
                                </div>

                                <!-- Mensajes de error -->
                                @if ($errors->any())
                                    <div class="alert alert-dismissible fade show mb-4" role="alert" style="background: #ffe4e6; border: none; border-radius: 12px; color: #000;">
                                        <span class="alert-text">❌ {{ $errors->first() }}</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <!-- Mensaje de éxito (ej: logout) -->
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                        <span class="alert-text">✅ {{ session('success') }}</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('admin.login.post') }}">
                                    @csrf

                                    <div class="mb-4">
                                        <label class="form-label font-weight-bold" style="color: #000; font-size: 0.9rem;">
                                            Email
                                        </label>
                                        <input type="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               name="email"
                                               id="email"
                                               placeholder="jordi@gravelemporda360.com"
                                               value="{{ old('email') }}"
                                               required
                                               autofocus
                                               style="border-radius: 12px; border: 1px solid #e5e5e5; padding: 0.75rem 1rem; font-size: 0.95rem;">
                                        @error('email')
                                            <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label font-weight-bold" style="color: #000; font-size: 0.9rem;">
                                            Contraseña
                                        </label>
                                        <input type="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               name="password"
                                               id="password"
                                               placeholder="••••••••"
                                               required
                                               style="border-radius: 12px; border: 1px solid #e5e5e5; padding: 0.75rem 1rem; font-size: 0.95rem;">
                                        @error('password')
                                            <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" style="border-radius: 6px;">
                                        <label class="form-check-label" for="rememberMe" style="color: #666; font-size: 0.9rem;">
                                            Recordarme
                                        </label>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-lg" style="background: #8B6F47; color: white; border-radius: 12px; padding: 0.875rem; font-weight: 600; font-size: 1rem;">
                                            Iniciar Sesión
                                        </button>
                                    </div>

                                    <div class="text-center mt-4">
                                        <p class="text-muted mb-0" style="font-size: 0.85rem;">
                                            Gestión de rutas, paquetes, blog y reservas
                                        </p>
                                    </div>
                                </form>
                            </div>

                            <!-- Columna Derecha - Branding Gravel -->
                            <div class="col-lg-6 d-none d-lg-flex p-0" style="position: relative; background: linear-gradient(135deg, #8B6F47 0%, #6B8E23 100%);">
                                <div class="d-flex flex-column justify-content-center align-items-center w-100 p-5 position-relative" style="z-index: 2;">
                                    <h2 class="text-white font-weight-bolder mb-3 text-center" style="font-size: 2.2rem;">
                                        Gravel Empordà 360º
                                    </h2>
                                    <p class="text-white opacity-9 text-center mb-5" style="font-size: 1.1rem; max-width: 400px;">
                                        Panel de administración para gestionar rutas cicloturistas, paquetes, blog y reservas de clientes.
                                    </p>

                                    <div class="w-100" style="max-width: 400px;">
                                        <div class="d-flex align-items-center mb-3">
                                            <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                                <i class="fas fa-route text-white"></i>
                                            </div>
                                            <p class="text-white mb-0" style="font-size: 0.95rem;">Gestión completa de rutas gravel</p>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                                <i class="fas fa-box-open text-white"></i>
                                            </div>
                                            <p class="text-white mb-0" style="font-size: 0.95rem;">Paquetes de 3, 5 y 7 días</p>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                                                <i class="fas fa-envelope text-white"></i>
                                            </div>
                                            <p class="text-white mb-0" style="font-size: 0.95rem;">Reservas y contacto con clientes</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Patrón decorativo sutil -->
                                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; opacity: 0.1; background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); z-index: 1;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
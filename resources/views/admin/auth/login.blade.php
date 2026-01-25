@extends('layouts.user_type.guest')

@section('content')
<main class="main-content mt-0">
  <section class="min-vh-100 d-flex align-items-center" style="background: #f8f9fa;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10 col-md-11">

          <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">

            <div class="row g-0">

              <!-- Lado izquierdo: Formulario (el que más se parece a tu imagen) -->
              <div class="col-lg-7 p-5 p-lg-5 bg-white">

                <!-- Logo + Título -->
                <div class="text-center mb-5">
                  <div class="mb-3">
                    <!-- Icono o logo pequeño - puedes reemplazar con <img> real -->
                    <i class="fas fa-map-marked-alt fa-3x" style="color: #8B6F47;"></i>
                  </div>
                  <h4 class="fw-bold mb-1" style="color: #2c3e50; font-size: 1.6rem;">Gravel Empordà 360°</h4>
                  <p class="text-muted mb-1 small">Panel Administrativo</p>
                  <p class="text-muted mb-4" style="font-size: 0.95rem;">
                    Gestión integral de rutas, paquetes y reservas
                  </p>
                </div>

                <!-- Mensajes -->
                @if ($errors->any())
                  <div class="alert alert-danger border-0 rounded-3 mb-4 py-3" role="alert" style="background: rgba(220,53,69,0.08);">
                    {{ $errors->first() }}
                  </div>
                @endif

                @if (session('success'))
                  <div class="alert alert-success border-0 rounded-3 mb-4 py-3" role="alert">
                    {{ session('success') }}
                  </div>
                @endif

                <form method="POST" action="{{ route('admin.login.post') }}">
                  @csrf

                  <!-- Email -->
                  <div class="mb-4">
                    <label class="form-label fw-medium text-dark" style="font-size: 0.95rem;">Correo electrónico</label>
                    <input type="email"
                           class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                           name="email"
                           placeholder="admin@gravelemporda360.com"
                           value="{{ old('email') }}"
                           required autofocus
                           style="border: 1px solid #ced4da; padding: 0.75rem 1.25rem; font-size: 1rem; transition: all 0.2s;"
                           onfocus="this.style.borderColor='#b07c4e'; this.style.boxShadow='0 0 0 0.2rem rgba(176,124,78,0.15)'"
                           onblur="this.style.borderColor='#ced4da'; this.style.boxShadow='none'">
                    @error('email')
                      <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                  </div>

                  <!-- Contraseña -->
                  <div class="mb-4">
                    <label class="form-label fw-medium text-dark" style="font-size: 0.95rem;">Contraseña</label>
                    <input type="password"
                           class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                           name="password"
                           placeholder="••••••••••"
                           required
                           style="border: 1px solid #ced4da; padding: 0.75rem 1.25rem; font-size: 1rem; transition: all 0.2s;"
                           onfocus="this.style.borderColor='#b07c4e'; this.style.boxShadow='0 0 0 0.2rem rgba(176,124,78,0.15)'"
                           onblur="this.style.borderColor='#ced4da'; this.style.boxShadow='none'">
                    @error('password')
                      <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                  </div>

                  <!-- Recordar + Olvidé -->
                  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                      <label class="form-check-label text-muted small" for="remember">Recordarme</label>
                    </div>
                    <a href="#" class="small fw-medium" style="color: #8B6F47; text-decoration: none;">¿Olvidaste tu contraseña?</a>
                  </div>

                  <!-- Botón -->
                  <div class="d-grid mb-4">
                    <button type="submit"
                            class="btn btn-lg text-white fw-bold rounded-3 py-3"
                            style="background: #8B6F47; border: none; font-size: 1.1rem; letter-spacing: 0.5px; text-transform: uppercase;">
                      INICIAR SESIÓN
                    </button>
                  </div>

                </form>

                <p class="text-center text-muted small mt-3">
                  Gravel Empordà 360° © {{ date('Y') }} • Todos los derechos reservados
                </p>

              </div>

              <!-- Lado derecho: Oculto en mobile, o puedes mantenerlo con color sólido si lo deseas -->
              <div class="col-lg-5 d-none d-lg-block bg-dark position-relative" style="background: #8B6F47 !important;">

                <div class="position-absolute top-0 start-0 end-0 bottom-0" style="background: rgba(0,0,0,0.25);"></div>

                <div class="position-relative h-100 d-flex align-items-center p-5 text-white" style="z-index: 2;">
                  <div>
                     <p class="lead mb-5 opacity-90">
                      Administración profesional de experiencias gravel premium en el Empordà
                    </p>

                    <!-- Lista de features -->
                    <div class="d-flex flex-column gap-4">
                      <div class="d-flex align-items-start">
                        <div class="me-3 mt-1">
                          <div style="width: 42px; height: 42px; background: rgba(255,255,255,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-route"></i>
                          </div>
                        </div>
                        <div>
             <h6 class="mb-1 fw-semibold" style="color: white !important;">Rutas gravel detalladas</h6>
<small class="opacity-75" style="color: white !important;">Track, altimetría, POIs y fotos</small>
                        </div>
                      </div>

                      <div class="d-flex align-items-start">
                        <div class="me-3 mt-1">
                          <div style="width: 42px; height: 42px; background: rgba(255,255,255,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-suitcase-rolling"></i>
                          </div>
                        </div>
                        <div>
                          <h6 class="mb-1 fw-semibold" style="color: white !important;">Paquetes multi-día</h6>
                          <small class="opacity-75" style="color: white !important;">3, 5 y 7 días con alojamiento premium</small>
                        </div>
                      </div>

                      <div class="d-flex align-items-start">
                        <div class="me-3 mt-1">
                          <div style="width: 42px; height: 42px; background: rgba(255,255,255,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar-check"></i>
                          </div>
                        </div>
                        <div>
                          <h6 class="mb-1 fw-semibold" style="color: white !important;">Reservas y CRM</h6>
                          <small class="opacity-75" style="color: white !important;">Seguimiento de clientes y pagos</small>
                        </div>
                      </div>
                    </div>
                  </div>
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
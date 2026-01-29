<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <title>Gravel Empordà - Panel Control</title>
    
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.3') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        /* Ajuste de márgenes para el contenido principal con el sidebar colapsado */
        @media (min-width: 1200px) {
            .main-content {
                margin-left: 100px !important; /* Espacio para el sidebar de 85px */
                transition: margin-left 0.4s ease;
            }
            .mobile-menu-btn { display: none !important; }
        }

        @media (max-width: 1199.98px) {
            #sidenav-main { transform: translateX(-110%); }
            #sidenav-main.show { transform: translateX(0); }
            .main-content { margin-left: 0 !important; padding-top: 60px; }
        }

        #sidenav-main { transition: transform 0.3s ease-in-out, width 0.4s ease; }
    </style>
</head>

<body class="g-sidenav-show bg-gray-100">

    {{-- Bloque para Administradores --}}
    @if(Auth::guard('admin')->check())
        
        {{-- Botón móvil --}}
        <div class="mobile-menu-btn d-xl-none" style="position: fixed; top: 15px; left: 15px; z-index: 1100;">
            <button onclick="toggleSidebar()" class="btn btn-dark p-2">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        {{-- Overlay móvil --}}
        <div id="sidebarOverlay" onclick="toggleSidebar()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1040;"></div>

        {{-- SIDEBAR GLOBAL --}}
        @include('layouts.navbars.auth.sidebar')

        {{-- CONTENIDO --}}
        <div class="main-content">
            @yield('content')
        </div>

    {{-- Bloque para Usuarios normales o Invitados --}}
    @elseif(auth()->check())
        @yield('auth')
    @else
        @yield('guest')
    @endif

    {{-- Scripts... (mantén tus scripts de JS iguales al archivo original) --}}
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/soft-ui-dashboard.min.js?v=1.0.3') }}"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidenav-main');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
        }
    </script>
    @stack('dashboard')
</body>
</html>
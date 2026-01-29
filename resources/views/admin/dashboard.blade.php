@extends('layouts.app')

@section('content')
    @include('layouts.navbars.auth.sidebar')

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AOS para animaciones -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 overflow-auto"
          style="background: linear-gradient(180deg, #f8f5f2 0%, #f0e9e1 100%);">
        <div class="container-fluid py-5">
            <!-- Header con animación -->
            <div class="row mb-5" data-aos="fade-down" data-aos-delay="100">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-4">
                        <div>
                            <h1 class="fw-extrabold mb-1 text-dark" style="font-size: 3rem; letter-spacing: -1px; line-height: 1;">
                                👋 Bienvenido, {{ $admin->name }}
                            </h1>
                            <p class="text-muted mb-0 fw-medium" style="font-size: 1.1rem;">
                                {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                            </p>
                        </div>
                        <div class="avatar rounded-circle shadow-lg overflow-hidden"
                             style="width: 80px; height: 80px; background: linear-gradient(135deg, #8B6F47 0%, #A68A64 100%); display: flex; align-items: center; justify-content: center; transition: transform 0.4s ease;">
                            <span class="text-white fw-bold" style="font-size: 2.2rem;">
                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjetas de estadísticas - agregada Historias Pendientes -->
            <div class="row g-4 mb-5">
                @php
                    $cards = [
                        [
                            'icon' => 'fa-route',
                            'color' => '#6B8E23',
                            'bg' => 'rgba(107,142,35,0.1)',
                            'label' => 'Rutas Ciclistas',
                            'value' => $stats['total_routes'] ?? 0,
                            'route' => 'admin.routes.index'
                        ],
                        [
                            'icon' => 'fa-box-open',
                            'color' => '#8B6F47',
                            'bg' => 'rgba(139,111,71,0.1)',
                            'label' => 'Paquetes',
                            'value' => $stats['total_packages'] ?? 0,
                            'route' => 'admin.packages.index'
                        ],
                        [
                            'icon' => 'fa-blog',
                            'color' => '#3b82f6',
                            'bg' => 'rgba(59,130,246,0.1)',
                            'label' => 'Entradas de Blog',
                            'value' => $stats['total_blog_posts'] ?? 0,
                            'route' => 'admin.blog.index'
                        ],
                        [
                            'icon' => 'fa-envelope-open-text',
                            'color' => '#f59e0b',
                            'bg' => 'rgba(245,158,11,0.1)',
                            'label' => 'Reservas',
                            'value' => $stats['total_reservations'] ?? 0,
                            'pending' => $stats['pending_reservations'] ?? 0,
                            'route' => 'admin.reservations.index'
                        ],
                        // Nueva tarjeta: Historias Pendientes
                        [
                            'icon' => 'fa-comment-dots',
                            'color' => '#d97706',
                            'bg' => 'rgba(217,119,6,0.1)',
                            'label' => 'Historias Pendientes',
                            'value' => $stats['pending_stories'] ?? 0,
                            'pending' => $stats['pending_stories'] ?? 0,
                            'route' => 'admin.pending-stories.index'
                        ],
                    ];
                @endphp

                @foreach($cards as $index => $card)
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <a href="{{ route($card['route']) }}" class="text-decoration-none">
                            <div class="card border-0 h-100 rounded-4 overflow-hidden shadow-lg hover-lift"
                                 style="background: white; transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);">
                                <div class="card-body p-4 p-lg-5">
                                    <div class="d-flex justify-content-between align-items-start mb-4">
                                        <div class="rounded-3 p-3" style="background: {{ $card['bg'] }}; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; transition: transform 0.4s;">
                                            <i class="fas {{ $card['icon'] }}" style="color: {{ $card['color'] }}; font-size: 1.8rem;"></i>
                                        </div>
                                        @if(isset($card['pending']) && $card['pending'] > 0)
                                            <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold animate-pulse">
                                                {{ $card['pending'] }} pendientes
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="fw-bolder mb-1 text-dark" style="font-size: 2.8rem; line-height: 1;">
                                        {{ number_format($card['value']) }}
                                    </h3>
                                    <p class="text-muted mb-0 fw-medium" style="font-size: 1rem;">
                                        {{ $card['label'] }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Gráficas -->
            <div class="row g-4 mb-5">
                <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                    <div class="card border-0 rounded-4 shadow-lg h-100">
                        <div class="card-header bg-transparent border-0 pt-5 pb-0 px-5">
                            <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.5rem;">Reservas este año</h5>
                            <p class="text-muted mb-0" style="font-size: 0.95rem;">Tendencia mensual</p>
                        </div>
                        <div class="card-body p-5">
                            <canvas id="reservasChart" height="220"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                    <div class="card border-0 rounded-4 shadow-lg h-100">
                        <div class="card-header bg-transparent border-0 pt-5 pb-0 px-5">
                            <h5 class="fw-bold mb-1 text-dark" style="font-size: 1.5rem;">Paquetes más populares</h5>
                            <p class="text-muted mb-0" style="font-size: 0.95rem;">Por duración</p>
                        </div>
                        <div class="card-body p-5 d-flex align-items-center justify-content-center">
                            <canvas id="paquetesChart" height="240"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Accesos Rápidos - agregada Historias Pendientes -->
            <div class="row" data-aos="fade-up" data-aos-delay="400">
                <div class="col-12 mb-5">
                    <h2 class="fw-bolder text-dark" style="font-size: 2rem;">Accesos Rápidos</h2>
                </div>

                @php
                    $quickAccess = [
                        [
                            'route' => 'admin.routes.index',
                            'icon' => 'fa-route',
                            'color' => '#6B8E23',
                            'bg' => 'rgba(107,142,35,0.1)',
                            'title' => 'Rutas Ciclistas',
                            'desc' => ($stats['total_routes'] ?? 0) . ' rutas activas'
                        ],
                        [
                            'route' => 'admin.packages.index',
                            'icon' => 'fa-box-open',
                            'color' => '#8B6F47',
                            'bg' => 'rgba(139,111,71,0.1)',
                            'title' => 'Paquetes',
                            'desc' => ($stats['total_packages'] ?? 0) . ' paquetes disponibles'
                        ],
                        [
                            'route' => 'admin.blog.index',
                            'icon' => 'fa-blog',
                            'color' => '#3b82f6',
                            'bg' => 'rgba(59,130,246,0.1)',
                            'title' => 'Blog',
                            'desc' => ($stats['total_blog_posts'] ?? 0) . ' entradas publicadas'
                        ],
                        [
                            'route' => 'admin.reservations.index',
                            'icon' => 'fa-envelope-open-text',
                            'color' => '#f59e0b',
                            'bg' => 'rgba(245,158,11,0.1)',
                            'title' => 'Reservas',
                            'desc' => ($stats['total_reservations'] ?? 0) . ' totales'
                        ],
                        // Nueva: Historias Pendientes
                        [
                            'route' => 'admin.pending-stories.index',
                            'icon' => 'fa-comment-dots',
                            'color' => '#d97706',
                            'bg' => 'rgba(217,119,6,0.1)',
                            'title' => 'Historias Pendientes',
                            'desc' => ($stats['pending_stories'] ?? 0) . ' por revisar'
                        ],
                    ];
                @endphp

                @foreach($quickAccess as $index => $item)
                    <div class="col-lg-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="{{ $index * 150 }}">
                        <a href="{{ route($item['route']) }}" class="text-decoration-none">
                            <div class="card border-0 rounded-4 shadow-lg hover-lift h-100"
                                 style="transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); background: white;">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 p-4 me-4" style="background: {{ $item['bg'] }}; width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; transition: transform 0.4s;">
                                            <i class="fas {{ $item['icon'] }}" style="color: {{ $item['color'] }}; font-size: 2rem;"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-2 text-dark" style="font-size: 1.3rem;">{{ $item['title'] }}</h6>
                                            <p class="text-muted mb-0" style="font-size: 0.95rem;">{{ $item['desc'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </main>

    <!-- Inicializar AOS -->
    <script>
        AOS.init({ duration: 800, once: true, easing: 'ease-out' });
    </script>

   
<!-- Scripts al final -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Gráfica Reservas
        const ctxReservas = document.getElementById('reservasChart')?.getContext('2d');
        if (ctxReservas) {
            new Chart(ctxReservas, {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                    datasets: [{
                        label: 'Reservas',
                        data: [12, 19, 25, 38, 45, 60, 72, 85, 68, 55, 40, 30],
                        borderColor: '#8B6F47',
                        backgroundColor: 'rgba(139, 111, 71, 0.25)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#8B6F47',
                        pointBorderWidth: 3,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    animation: { duration: 2000, easing: 'easeOutQuart' },
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    },
                    interaction: { mode: 'index', intersect: false }
                }
            });
        }

        // Gráfica Paquetes
        const ctxPaquetes = document.getElementById('paquetesChart')?.getContext('2d');
        if (ctxPaquetes) {
            new Chart(ctxPaquetes, {
                type: 'doughnut',
                data: {
                    labels: ['3 días', '5 días', '7 días'],
                    datasets: [{
                        data: [35, 45, 20],
                        backgroundColor: ['#6B8E23', '#8B6F47', '#A68A64'],
                        borderWidth: 0,
                        hoverOffset: 20,
                    }]
                },
                options: {
                    responsive: true,
                    animation: { animateRotate: true, animateScale: true, duration: 1800 },
                    cutout: '70%',
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { size: 14, weight: '500' } } }
                    }
                }
            });
        }
    });
</script>
 
    <!-- Estilos adicionales -->
    <style>
        .hover-lift:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 25px 50px -12px rgba(139, 111, 71, 0.25) !important;
        }
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
    </style>
@endsection
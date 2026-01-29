<style>
    :root {
        --sidebar-bg: #ffffff;
        --sidebar-width-collapsed: 85px;
        --sidebar-width-expanded: 280px;
    }
    .custom-sidebar {
        position: fixed;
        top: 20px;
        left: 20px;
        bottom: 20px;
        width: var(--sidebar-width-collapsed);
        background: var(--sidebar-bg);
        border-radius: 24px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        z-index: 1050;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .custom-sidebar:hover {
        width: var(--sidebar-width-expanded);
    }
    .nav-text, .profile-info, .nav-category, .badge-red {
        opacity: 0;
        white-space: nowrap;
        transition: opacity 0.3s;
        pointer-events: none;
    }
    .custom-sidebar:hover .nav-text,
    .custom-sidebar:hover .profile-info,
    .custom-sidebar:hover .nav-category,
    .custom-sidebar:hover .badge-red {
        opacity: 1;
        pointer-events: auto;
    }
    .nav-link-custom {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        margin: 4px 12px;
        border-radius: 14px;
        color: #333 !important;
        text-decoration: none;
        transition: all 0.2s;
    }
    .nav-link-custom:hover, .nav-link-custom.active {
        background-color: #f8f9fa;
        color: #8B6F47 !important;
    }
    .nav-link-custom i {
        min-width: 45px;
        font-size: 1.2rem;
        text-align: center;
    }
    .badge-red {
        border-radius: 8px;
        font-size: 0.7rem;
        padding: 2px 8px;
    }
</style>

<aside class="custom-sidebar" id="sidenav-main">
    <div class="p-3 d-flex align-items-center">
        <div style="min-width: 45px; height: 45px; background: #8B6F47; border-radius: 12px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
            <span class="text-white font-weight-bold" style="font-size: 1.2rem;">
                {{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}
            </span>
        </div>
        <div class="profile-info ms-3">
            <h6 class="mb-0 text-sm font-weight-bold">{{ Auth::guard('admin')->user()->name ?? 'Administrador' }}</h6>
            <small class="text-xs text-muted">Online</small>
        </div>
    </div>

    <div class="mt-3">
        <div class="nav-category px-4 small opacity-5 text-uppercase font-weight-bold" style="font-size: 0.6rem; color: #8B6F47;">
            Principal
        </div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i>
            <span class="nav-text">Dashboard</span>
        </a>

        <div class="nav-category px-4 mt-3 small opacity-5 text-uppercase font-weight-bold" style="font-size: 0.6rem; color: #8B6F47;">
            Gestión
        </div>
        <a href="{{ route('admin.routes.index') }}" class="nav-link-custom {{ Request::is('admin/routes*') ? 'active' : '' }}">
            <i class="fas fa-route"></i>
            <span class="nav-text">Rutas Ciclistas</span>
        </a>
        <a href="{{ route('admin.packages.index') }}" class="nav-link-custom {{ Request::is('admin/packages*') ? 'active' : '' }}">
            <i class="fas fa-box-open"></i>
            <span class="nav-text">Paquetes</span>
        </a>
        <a href="{{ route('admin.blog.index') }}" class="nav-link-custom {{ Request::is('admin/blog*') ? 'active' : '' }}">
            <i class="fas fa-blog"></i>
            <span class="nav-text">Blog</span>
        </a>

        <!-- Nueva sección: Historias Pendientes -->
        <div class="nav-category px-4 mt-3 small opacity-5 text-uppercase font-weight-bold" style="font-size: 0.6rem; color: #8B6F47;">
            Contenido Comunitario
        </div>
        <a href="{{ route('admin.pending-stories.index') }}" class="nav-link-custom {{ Request::is('admin/pending-stories*') ? 'active' : '' }}">
            <i class="fas fa-comment-dots"></i> <!-- Icono de comentarios/historias -->
            <span class="nav-text">Historias Pendientes</span>
            @php
                $pendingStoriesCount = \App\Models\PendingStory::where('status', 'pending')->count();
            @endphp
            @if($pendingStoriesCount > 0)
                <span class="badge-red ms-auto bg-danger text-white shadow-sm">{{ $pendingStoriesCount }}</span>
            @endif
        </a>

        <div class="nav-category px-4 mt-3 small opacity-5 text-uppercase font-weight-bold" style="font-size: 0.6rem; color: #8B6F47;">
            Clientes
        </div>
        <a href="{{ route('admin.reservations.index') }}" class="nav-link-custom {{ Request::is('admin/reservations*') ? 'active' : '' }}">
            <i class="fas fa-envelope-open-text"></i>
            <span class="nav-text">Reservas</span>
            @php
                $pendingCount = \App\Models\Reservation::where('status', 'pending')->count();
            @endphp
            @if($pendingCount > 0)
                <span class="badge-red ms-auto bg-danger text-white shadow-sm">{{ $pendingCount }}</span>
            @endif
        </a>
    </div>
</aside>
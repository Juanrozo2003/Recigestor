@php
    $currentRoute = request()->route()->getName();
@endphp

<aside class="admin-sidebar" id="adminSidebar">
    {{-- Header del sidebar --}}
    <div class="sidebar-brand">
        <h4><i class="fas fa-recycle me-2"></i>Recigestor</h4>
        <small>Panel de Administracion</small>
    </div>

    {{-- Info del usuario --}}
    <div class="text-center py-3" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px; background: rgba(255,255,255,0.15);">
            <i class="fas fa-user fa-lg"></i>
        </div>
        <div class="fw-semibold">{{ Auth::user()->nombre }}</div>
        <small>
            @if(Auth::user()->isRoot())
                <span class="badge bg-danger">Root</span>
            @else
                <span class="badge bg-info">Auxiliar</span>
            @endif
        </small>
    </div>

    {{-- Menu principal --}}
    <nav class="sidebar-nav">
        <ul class="sidebar-menu">

            {{-- Dashboard --}}
            <li class="nav-item">
                <a class="nav-link {{ $currentRoute === 'admin.dashboard' ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Panel principal">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>
            </li>

            {{-- Gestion --}}
            <li class="menu-header">Gestion</li>
            <li class="nav-item">
                <a class="nav-link {{ str_starts_with($currentRoute, 'admin.usuarios') ? 'active' : '' }}"
                   href="{{ route('admin.usuarios.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Administrar usuarios del sistema">
                    <i class="fas fa-users"></i>Usuarios
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ str_starts_with($currentRoute, 'admin.puntos') ? 'active' : '' }}"
                   href="{{ route('admin.puntos.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Gestionar puntos de bienestar">
                    <i class="fas fa-star"></i>Puntos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ str_starts_with($currentRoute, 'admin.historial') ? 'active' : '' }}"
                   href="{{ route('admin.historial.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Historial de reciclajes">
                    <i class="fas fa-history"></i>Historial
                </a>
            </li>

            {{-- Sistema (solo root) --}}
            @if(Auth::user()->isRoot())
            <li class="menu-header">Sistema</li>
            <li class="nav-item">
                <a class="nav-link {{ str_starts_with($currentRoute, 'admin.catalogos') ? 'active' : '' }}"
                   href="{{ route('admin.catalogos.tipos') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Tipos de residuo y contenedores">
                    <i class="fas fa-tags"></i>Catalogos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ str_starts_with($currentRoute, 'admin.configuracion') ? 'active' : '' }}"
                   href="{{ route('admin.configuracion.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Parametros globales del sistema">
                    <i class="fas fa-cog"></i>Configuracion
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ str_starts_with($currentRoute, 'admin.auditoria') ? 'active' : '' }}"
                   href="{{ route('admin.auditoria.index') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Registro de auditoria">
                    <i class="fas fa-shield-alt"></i>Auditoria
                </a>
            </li>
            @endif

            {{-- Enlaces inferiores --}}
            <li><hr class="text-white-50 mx-3 my-2"></li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" data-bs-toggle="tooltip" data-bs-placement="right" title="Ir al inicio">
                    <i class="fas fa-home"></i>Inicio
                </a>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a class="nav-link" href="#" onclick="event.preventDefault(); this.closest('form').submit();" data-bs-toggle="tooltip" data-bs-placement="right" title="Cerrar sesion">
                        <i class="fas fa-sign-out-alt"></i>Cerrar Sesion
                    </a>
                </form>
            </li>
        </ul>
    </nav>
</aside>

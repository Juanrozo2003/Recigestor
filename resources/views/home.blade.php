{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Recigestor - Inicio')

@section('content')
<div class="container py-4">
    {{-- Hero Section --}}
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold text-success mb-3">
                    <i class="fas fa-recycle me-2"></i>
                    Bienvenido a Recigestor
                </h1>
                <p class="lead fs-5 text-muted">
                    Reciclar es clave para cuidar el medio ambiente. ¡Únete a nosotros y aprende cómo!
                </p>
            </div>

            {{-- Botones de acción --}}
            <div class="text-center mb-5">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-success btn-lg me-3 px-4">
                        <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-success btn-lg px-4">
                        <i class="fas fa-user-plus"></i> Registrarse
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg me-3 px-4">
                        <i class="fas fa-tachometer-alt"></i> Ir al Dashboard
                    </a>
                    <a href="{{ route('clasificacion.index') }}" class="btn btn-outline-success btn-lg px-4">
                        <i class="fas fa-camera"></i> Clasificar Residuos
                    </a>
                @endguest
            </div>

            {{-- Imagen principal --}}
            <div class="text-center mb-5">
                <img src="{{ asset('images/Designer.jpeg') }}" 
                     alt="Imagen de Reciclaje" 
                     class="img-fluid rounded-4 shadow-lg"
                     style="max-height: 400px; object-fit: cover;">
            </div>

            {{-- Sección de clasificación (solo para usuarios autenticados) --}}
            @auth
            <div class="card shadow-lg border-0 rounded-4 mb-5">
                <div class="card-header bg-success text-white text-center py-4 rounded-top-4">
                    <h2 class="mb-0">
                        <i class="fas fa-recycle me-2"></i>
                        Clasificación de Residuos
                    </h2>
                    <p class="mb-0 mt-2">Comienza a clasificar tus residuos y gana puntos de bienestar</p>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <a href="{{ route('clasificacion.index') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-camera"></i> Ver Clasificación de Residuos
                        </a>
                    </div>

                    {{-- Últimos reciclajes del usuario --}}
                    <h4 class="mb-3">
                        <i class="fas fa-history text-success me-2"></i>
                        Tus últimos reciclajes
                    </h4>
                    
                    @php
                        $ultimosReciclajes = App\Models\RegistroReciclaje::with(['tipoResiduo', 'contenedor'])
                            ->where('usuario_id', Auth::id())
                            ->orderBy('fecha', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp
                    
                    @if($ultimosReciclajes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-success">
                                    <tr>
                                        <th><i class="fas fa-calendar me-1"></i> Fecha</th>
                                        <th><i class="fas fa-tag me-1"></i> Tipo</th>
                                        <th><i class="fas fa-trash-can me-1"></i> Contenedor</th>
                                        <th><i class="fas fa-star me-1"></i> Puntos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ultimosReciclajes as $reciclaje)
                                    <tr>
                                        <td>{{ $reciclaje->fecha->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="fw-semibold">
                                                {{ $reciclaje->tipoResiduo->nombre ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($reciclaje->contenedor)
                                                <span class="badge" 
                                                      style="background-color: {{ $reciclaje->contenedor->color_hex ?? '#ccc' }}; 
                                                             color: {{ $reciclaje->contenedor->color == 'blanco' ? '#000' : '#fff' }}">
                                                    {{ ucfirst($reciclaje->contenedor->color ?? 'N/A') }}
                                                </span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                +{{ $reciclaje->puntos_obtenidos }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <a href="{{ route('clasificacion.historial') }}" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-list"></i> Ver historial completo
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5 bg-light rounded-3">
                            <i class="fas fa-recycle fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-3">Aún no has realizado reciclajes. ¡Comienza ahora!</p>
                            <a href="{{ route('clasificacion.index') }}" class="btn btn-success">
                                <i class="fas fa-camera"></i> Clasificar Residuo
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endauth

            {{-- Estadísticas generales del sistema --}}
            <div class="card shadow-lg border-0 rounded-4 mb-4">
                <div class="card-header bg-gradient text-white text-center py-4 rounded-top-4" 
                     style="background: linear-gradient(135deg, #1a5e20 0%, #0d3b11 100%);">
                    <h2 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Impacto Ambiental
                    </h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    {{ App\Models\Usuario::where('rol', 'user')->where('activo', 1)->count() }}
                                </h3>
                                <p class="text-muted mb-0">Usuarios Activos</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-recycle fa-3x text-success mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    {{ App\Models\RegistroReciclaje::count() }}
                                </h3>
                                <p class="text-muted mb-0">Reciclajes Totales</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-layer-group fa-3x text-info mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    {{ App\Models\RegistroReciclaje::count() }}
                                </h3>
                                <p class="text-muted mb-0">Depósitos Totales</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <i class="fas fa-star fa-3x text-warning mb-3"></i>
                                <h3 class="fw-bold text-dark">
                                    {{ App\Models\Usuario::sum('puntos_bienestar') }}
                                </h3>
                                <p class="text-muted mb-0">Puntos Totales</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            {{-- Tipos de residuos y contenedores --}}
            <div class="row g-4 mb-4">
                <div class="col-md-12">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light py-3">
                            <h4 class="mb-0">
                                <i class="fas fa-info-circle text-success me-2"></i>
                                Tipos de Contenedores
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @php
                                    $contenedores = App\Models\Contenedor::all();
                                @endphp
                                @foreach($contenedores as $contenedor)
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center p-3 border rounded-3">
                                        <div class="me-3">
                                            <span class="badge p-3" 
                                                  style="background-color: {{ $contenedor->color_hex }}; 
                                                         color: {{ $contenedor->color == 'blanco' ? '#000' : '#fff' }}">
                                                <i class="fas {{ $contenedor->icono ?? 'fa-trash-can' }} fa-2x"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <h6 class="mb-1">{{ ucfirst($contenedor->color) }}</h6>
                                            <p class="mb-0 small text-muted">{{ $contenedor->descripcion }}</p>
                                            <span class="badge bg-success mt-2">{{ $contenedor->puntos_base }} pts/kg</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .stat-card {
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .bg-gradient {
        background: linear-gradient(135deg, #1a5e20 0%, #0d3b11 100%);
    }
    .table-hover tbody tr:hover {
        background-color: rgba(25, 135, 84, 0.05);
    }
    .rounded-4 {
        border-radius: 1rem !important;
    }
    .rounded-top-4 {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
    }
</style>
@endpush
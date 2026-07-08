{{-- resources/views/dashboard/user.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container py-4">
    {{-- Mensaje de bienvenida --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('welcome'))
        <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-party-horn me-2"></i> 
            ¡Gracias por unirte! Has recibido <strong>{{ session('puntos_iniciales', 100) }} puntos</strong> de bienvenida.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header de bienvenida --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4 bg-gradient-success text-white border-0 rounded-4">
                <div class="card-body py-4">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-user-circle fa-3x"></i>
                        </div>
                        <div>
                            <h2 class="mb-1">{{ $mensajeBienvenida }}</h2>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ now()->format('l, d \d\e F \d\e Y') }}
                            </p>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-light text-dark p-3">
                                <i class="fas fa-user me-1"></i> {{ ucfirst($usuario->rol) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjetas de información --}}
    <div class="row g-4">
        {{-- Puntos --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-success border-2 rounded-4 stat-card">
                <div class="card-body text-center p-4">
                    <div class="icon-circle bg-warning bg-opacity-10 mx-auto mb-3">
                        <i class="fas fa-star fa-2x text-warning"></i>
                    </div>
                    <h3 class="card-title mb-3">Puntos Bienestar</h3>
                    <p class="display-3 text-success fw-bold mb-2">{{ number_format($puntosTotales) }}</p>
                    <p class="text-muted mb-0">puntos acumulados</p>
                    @if($puntosTotales >= 500)
                        <span class="badge bg-warning text-dark mt-3">
                            <i class="fas fa-crown"></i> ¡Puedes canjear!
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Información Académica --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 stat-card">
                <div class="card-body p-4">
                    <h4 class="card-title mb-3">
                        <i class="fas fa-graduation-cap text-success me-2"></i> 
                        Información Académica
                    </h4>
                    <hr class="my-3">
                    <div class="info-item mb-3">
                        <span class="text-muted"><i class="fas fa-book me-2"></i>Carrera:</span>
                        <p class="fw-semibold mb-0">{{ $usuario->carrera ?? 'No especificada' }}</p>
                    </div>
                    <div class="info-item mb-3">
                        <span class="text-muted"><i class="fas fa-layer-group me-2"></i>Semestre:</span>
                        <p class="fw-semibold mb-0">{{ $usuario->semestre ?? 'No especificado' }}</p>
                    </div>
                    <div class="info-item mb-3">
                        <span class="text-muted"><i class="fas fa-clock me-2"></i>Jornada:</span>
                        <p class="fw-semibold mb-0">{{ ucfirst($usuario->jornada ?? 'No especificada') }}</p>
                    </div>
                    <div class="info-item">
                        <span class="text-muted"><i class="fas fa-phone me-2"></i>Teléfono:</span>
                        <p class="fw-semibold mb-0">{{ $usuario->telefono ?? 'No especificado' }}</p>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3">
                    <a href="{{ route('perfil.edit') }}" class="btn btn-outline-success btn-sm w-100">
                        <i class="fas fa-edit me-1"></i> Editar Perfil
                    </a>
                </div>
            </div>
        </div>

        {{-- Estadísticas --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100 rounded-4 stat-card">
                <div class="card-body p-4">
                    <h4 class="card-title mb-3">
                        <i class="fas fa-chart-bar text-success me-2"></i> 
                        Tus Estadísticas
                    </h4>
                    <hr class="my-3">
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-recycle text-success me-2"></i>Total Reciclajes:</span>
                        <span class="badge bg-success fs-6">{{ $totalReciclajes }}</span>
                    </div>
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-layer-group text-info me-2"></i>Depósitos:</span>
                        <span class="badge bg-info fs-6">{{ $totalReciclajes }}</span>
                    </div>
                    <div class="stat-item d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-calendar-check text-primary me-2"></i>Miembro desde:</span>
                        <span class="fw-semibold">{{ $usuario->fecha_registro->format('d/m/Y') }}</span>
                    </div>
                    <div class="stat-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-sign-in-alt text-secondary me-2"></i>Último acceso:</span>
                        <span class="fw-semibold">
                            {{ $usuario->ultimo_login ? $usuario->ultimo_login->diffForHumans() : 'Primera vez' }}
                        </span>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3">
                    <div class="progress" style="height: 8px;">
                        @php
                            $meta = 1000;
                            $porcentaje = min(100, ($puntosTotales / $meta) * 100);
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $porcentaje }}%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block text-center">
                        {{ $puntosTotales }}/{{ $meta }} puntos para siguiente nivel
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- Acciones rápidas --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="mb-3">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Acciones Rápidas
                    </h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('clasificacion.index') }}" class="btn btn-success">
                            <i class="fas fa-camera me-1"></i> Clasificar Residuo
                        </a>
                        <a href="{{ route('clasificacion.historial') }}" class="btn btn-outline-success">
                            <i class="fas fa-list me-1"></i> Ver Historial
                        </a>
                        <a href="{{ route('clasificacion.estadisticas') }}" class="btn btn-outline-info">
                            <i class="fas fa-chart-pie me-1"></i> Estadísticas
                        </a>
                        <a href="{{ route('perfil.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-user me-1"></i> Mi Perfil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Últimos reciclajes --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-history text-success me-2"></i> 
                            Últimos Reciclajes
                        </h4>
                        @if($ultimosReciclajes->count() > 0)
                            <a href="{{ route('clasificacion.historial') }}" class="btn btn-sm btn-outline-success">
                                Ver todos <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($ultimosReciclajes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4"><i class="fas fa-calendar me-1"></i> Fecha</th>
                                        <th><i class="fas fa-tag me-1"></i> Tipo de Residuo</th>
                                        <th><i class="fas fa-trash-can me-1"></i> Contenedor</th>
                                        <th><i class="fas fa-weight-scale me-1"></i> Peso</th>
                                        <th><i class="fas fa-star me-1"></i> Puntos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ultimosReciclajes as $reciclaje)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-semibold">{{ $reciclaje->fecha->format('d/m/Y') }}</span>
                                            <br>
                                            <small class="text-muted">{{ $reciclaje->fecha->format('H:i') }}</small>
                                        </td>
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
                                                    <i class="fas {{ $reciclaje->contenedor->icono ?? 'fa-trash-can' }} me-1"></i>
                                                    {{ ucfirst($reciclaje->contenedor->color ?? 'N/A') }}
                                                </span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-success fs-6">
                                                <i class="fas fa-plus-circle me-1"></i>
                                                {{ $reciclaje->puntos_obtenidos }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-recycle fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Aún no has realizado reciclajes</h5>
                            <p class="text-muted mb-4">¡Comienza a reciclar y gana puntos!</p>
                            <a href="{{ route('clasificacion.index') }}" class="btn btn-success btn-lg">
                                <i class="fas fa-camera me-1"></i> Clasificar Residuo
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .icon-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .info-item p {
        margin-left: 1.8rem;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .progress {
        border-radius: 10px;
    }
    
    .progress-bar {
        border-radius: 10px;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
</style>
@endpush
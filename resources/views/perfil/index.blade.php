{{-- resources/views/perfil/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Mi Perfil - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Mi Perfil</li>
@endsection

@section('content')
<div class="container py-4">
    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        {{-- Columna izquierda: Información del perfil --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <div class="avatar-circle bg-success text-white mx-auto">
                            <span class="avatar-text">{{ substr($usuario->nombre, 0, 1) }}</span>
                        </div>
                    </div>
                    <h4 class="mb-1">{{ $usuario->nombre }}</h4>
                    <p class="text-muted mb-3">{{ $usuario->correo }}</p>
                    
                    @if($usuario->isAdmin())
                        <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                            <i class="fas fa-crown me-1"></i> Administrador
                        </span>
                    @else
                        <span class="badge bg-success mb-3 px-3 py-2">
                            <i class="fas fa-user me-1"></i> Usuario
                        </span>
                    @endif
                    
                    <hr>
                    
                    <div class="text-start">
                        <p class="mb-2">
                            <i class="fas fa-phone text-success me-2"></i>
                            <strong>Teléfono:</strong><br>
                            <span class="ms-4">{{ $usuario->telefono ?? 'No especificado' }}</span>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-calendar text-success me-2"></i>
                            <strong>Miembro desde:</strong><br>
                            <span class="ms-4">{{ $usuario->fecha_registro->format('d/m/Y') }}</span>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-sign-in-alt text-success me-2"></i>
                            <strong>Último acceso:</strong><br>
                            <span class="ms-4">{{ $usuario->ultimo_login ? $usuario->ultimo_login->diffForHumans() : 'Primera vez' }}</span>
                        </p>
                    </div>
                    
                    <hr>
                    
                    <a href="{{ route('perfil.edit') }}" class="btn btn-success w-100">
                        <i class="fas fa-edit me-1"></i> Editar Perfil
                    </a>
                </div>
            </div>
            
            {{-- Estadísticas rápidas --}}
            <div class="card shadow-sm border-0 rounded-4 mt-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-simple text-success me-2"></i>
                        Mis Estadísticas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span><i class="fas fa-recycle text-success me-2"></i>Total Reciclajes:</span>
                        <span class="badge bg-success">{{ $totalReciclajes }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-star text-warning me-2"></i>Puntos Ganados:</span>
                        <span class="badge bg-warning text-dark">{{ $totalPuntos }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Columna derecha: Información académica --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-success text-white py-3 rounded-top-4">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Información Académica
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Carrera</label>
                                <p class="fs-5 fw-semibold mb-0">{{ $usuario->carrera ?? 'No especificada' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Semestre</label>
                                <p class="fs-5 fw-semibold mb-0">{{ $usuario->semestre ?? 'No especificado' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Jornada</label>
                                <p class="fs-5 fw-semibold mb-0">{{ ucfirst($usuario->jornada ?? 'No especificada') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-box p-3 bg-light rounded-3">
                                <label class="text-muted small text-uppercase">Puntos Bienestar</label>
                                <p class="fs-5 fw-semibold mb-0 text-success">{{ number_format($usuario->puntos_bienestar) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Acciones rápidas --}}
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('clasificacion.index') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center border rounded-3">
                                    <i class="fas fa-camera fa-2x text-success mb-2"></i>
                                    <h6 class="mb-0">Clasificar Residuo</h6>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('clasificacion.historial') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center border rounded-3">
                                    <i class="fas fa-history fa-2x text-info mb-2"></i>
                                    <h6 class="mb-0">Ver Historial</h6>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <div class="action-card p-3 text-center border rounded-3">
                                    <i class="fas fa-tachometer-alt fa-2x text-primary mb-2"></i>
                                    <h6 class="mb-0">Dashboard</h6>
                                </div>
                            </a>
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
    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }
    
    .avatar-text {
        color: white;
    }
    
    .rounded-4 {
        border-radius: 1rem !important;
    }
    
    .rounded-top-4 {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
    }
    
    .info-box {
        transition: all 0.3s ease;
    }
    
    .info-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .action-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .action-card:hover {
        background-color: #f8f9fa;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #28a745 !important;
    }
</style>
@endpush
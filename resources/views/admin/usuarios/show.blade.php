@extends('admin.layouts.admin')
@section('page-title', 'Detalle de Usuario')

@section('title', 'Detalle de Usuario - Admin - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
    <li class="breadcrumb-item active">Detalle</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">
                    <i class="fas fa-user-circle text-success me-2"></i>
                    Detalle de Usuario
                </h2>
                <p class="text-muted mb-0">Información completa del usuario</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-success">
                    <i class="fas fa-edit me-1"></i> Editar
                </a>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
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

                    @if($usuario->rol == 'admin')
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
                            <i class="fas fa-graduation-cap text-success me-2"></i>
                            <strong>Carrera:</strong><br>
                            <span class="ms-4">{{ $usuario->carrera ?? 'No especificada' }}</span>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-layer-group text-success me-2"></i>
                            <strong>Semestre:</strong><br>
                            <span class="ms-4">{{ $usuario->semestre ? 'Semestre ' . $usuario->semestre : 'No especificado' }}</span>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-clock text-success me-2"></i>
                            <strong>Jornada:</strong><br>
                            <span class="ms-4">{{ ucfirst($usuario->jornada ?? 'No especificada') }}</span>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-toggle-on text-success me-2"></i>
                            <strong>Estado:</strong><br>
                            <span class="ms-4">
                                @if($usuario->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Inactivo</span>
                                @endif
                            </span>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-star text-warning me-2"></i>
                            <strong>Puntos:</strong><br>
                            <span class="ms-4">
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="fas fa-star me-1"></i>{{ number_format($usuario->puntos_bienestar) }}
                                </span>
                            </span>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-calendar text-success me-2"></i>
                            <strong>Registro:</strong><br>
                            <span class="ms-4">{{ $usuario->fecha_registro ? $usuario->fecha_registro->format('d/m/Y H:i') : 'N/A' }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-success text-white py-3 rounded-top-4">
                    <h5 class="mb-0">
                        <i class="fas fa-sync me-2"></i>
                        Ciclos de Reciclaje
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if(isset($ciclos) && $ciclos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Residuo</th>
                                        <th>Depósitos Acumulados</th>
                                        <th>Progreso</th>
                                        <th>Fecha Inicio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ciclos as $ciclo)
                                    <tr>
                                        <td class="align-middle">
                                            <span class="fw-semibold">{{ $ciclo->tipoResiduo->nombre ?? 'N/A' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            {{ $ciclo->depositos_acumulados ?? 0 }} / 5
                                        </td>
                                        <td class="align-middle">
                                            @php
                                                $progreso = (($ciclo->depositos_acumulados ?? 0) / 5) * 100;
                                            @endphp
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: {{ $progreso }}%"
                                                     aria-valuenow="{{ $progreso }}" aria-valuemin="0" aria-valuemax="100">
                                                    {{ number_format($progreso, 0) }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <small>{{ $ciclo->fecha_inicio ? $ciclo->fecha_inicio->format('d/m/Y') : 'N/A' }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-sync fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No hay ciclos de reciclaje registrados</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-success text-white py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Historial de Reciclaje
                    </h5>
                    @if(isset($historial))
                        <span class="badge bg-light text-dark">{{ $historial->total() }} registros</span>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if(isset($historial) && $historial->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Residuo</th>
                                        <th>Caneca</th>
                                        <th>Puntos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($historial as $registro)
                                    <tr>
                                        <td class="align-middle">
                                            <small>{{ $registro->fecha->format('d/m/Y H:i') }}</small>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold">{{ $registro->tipoResiduo->nombre ?? 'N/A' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            @php $color = $registro->contenedor->color ?? 'secondary'; @endphp
                                            <span class="badge bg-{{ $color === 'blanco' ? 'light text-dark border' : ($color === 'verde' ? 'success' : 'dark') }}">
                                                <i class="fas fa-trash me-1"></i>
                                                {{ $registro->contenedor->colorNombre ?? ucfirst($color) }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            @if($registro->puntos_obtenidos > 0)
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-star me-1"></i>+{{ $registro->puntos_obtenidos }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3">
                            {{ $historial->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No hay registros de reciclaje</p>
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
</style>
@endpush

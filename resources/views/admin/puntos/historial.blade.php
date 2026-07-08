@extends('admin.layouts.admin')
@section('page-title', 'Historial de Puntos')

@section('title', 'Historial de Ajustes de Puntos - ' . $usuario->nombre . ' - Recigestor')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <a href="{{ route('admin.puntos.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left me-1"></i> Volver a Gestión de Puntos
            </a>
            <div class="card shadow-sm bg-info text-white">
                <div class="card-body">
                    <h2 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Historial de Ajustes de Puntos
                    </h2>
                    <p class="mb-0 mt-1 opacity-75">{{ $usuario->nombre }} — {{ $usuario->correo }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h2 class="fw-bold">{{ $usuario->puntos_bienestar }}</h2>
                    <p class="text-muted mb-0">Puntos Actuales</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
                    <h2 class="fw-bold">{{ $historial->sum('puntos') }}</h2>
                    <p class="text-muted mb-0">Puntos Ajustados (suma)</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="fas fa-minus-circle fa-3x text-danger mb-3"></i>
                    <h2 class="fw-bold">{{ $historial->where('tipo', 'resta')->sum('puntos') }}</h2>
                    <p class="text-muted mb-0">Puntos Ajustados (resta)</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Registro de Ajustes</h5>
        </div>
        <div class="card-body p-0">
            @if($historial->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th class="text-center">Puntos Anteriores</th>
                                <th class="text-center">Cambio</th>
                                <th class="text-center">Puntos Nuevos</th>
                                <th>Admin</th>
                                <th>Motivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historial as $ajuste)
                            <tr>
                                <td>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $ajuste->fecha->format('d/m/Y H:i') }}
                                    </small>
                                </td>
                                <td>
                                    @if($ajuste->tipo === 'suma')
                                        <span class="badge bg-success">
                                            <i class="fas fa-plus me-1"></i> Suma
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-minus me-1"></i> Resta
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $ajuste->puntos_anteriores }}</td>
                                <td class="text-center">
                                    @if($ajuste->tipo === 'suma')
                                        <span class="text-success fw-bold">+{{ $ajuste->puntos }}</span>
                                    @else
                                        <span class="text-danger fw-bold">-{{ $ajuste->puntos }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-warning text-dark fs-6">{{ $ajuste->puntos_nuevos }}</span>
                                </td>
                                <td>
                                    <small>{{ $ajuste->admin->nombre ?? 'Sistema' }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $ajuste->motivo }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    <p>No hay ajustes de puntos registrados para este usuario</p>
                </div>
            @endif
        </div>
        @if($historial->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">
                {{ $historial->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Historial de Reciclaje - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item active">Historial</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-history text-success me-2"></i>
                Historial de Reciclaje
            </h2>
            <p class="text-muted">Todos tus reciclajes registrados.</p>
        </div>
    </div>

    {{-- Tarjetas de estadísticas --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-success mb-2">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $estadisticas['total_reciclajes'] }}</h3>
                    <p class="text-muted mb-0">Total reciclajes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-warning mb-2">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ number_format($estadisticas['total_puntos_ganados']) }}</h3>
                    <p class="text-muted mb-0">Puntos ganados</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-6 text-info mb-2">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $estadisticas['total_depositos'] }}</h3>
                    <p class="text-muted mb-0">Total depósitos</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Promedio diario --}}
    @if($estadisticas['promedio_diario'] > 0)
    <div class="alert alert-info d-flex align-items-center mb-4">
        <i class="fas fa-chart-line me-3 fa-lg"></i>
        <div>
            <strong>Promedio diario:</strong>
            {{ number_format($estadisticas['promedio_diario'], 2) }} puntos/día
        </div>
    </div>
    @endif

    {{-- Tabla de registros --}}
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Registros</h5>
            <span class="badge bg-light text-dark">{{ $registros->total() }} registros</span>
        </div>
        <div class="card-body p-0">
            @if($registros->count() > 0)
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
                            @foreach($registros as $registro)
                            <tr>
                                <td class="align-middle">
                                    <small>{{ $registro->fecha->format('d/m/Y H:i') }}</small>
                                </td>
                                <td class="align-middle">
                                    <span class="fw-semibold">{{ $registro->tipoResiduo->nombre ?? 'N/A' }}</span>
                                </td>
                                <td class="align-middle">
                                    @if($registro->contenedor)
                                        @php $color = $registro->contenedor->color ?? 'secondary'; @endphp
                                        <span class="badge bg-{{ match($color) {
                                            'blanco' => 'light text-dark border',
                                            'verde' => 'success',
                                            'negro' => 'dark',
                                            default => 'secondary'
                                        } }}">
                                            <i class="fas fa-trash me-1"></i>
                                            {{ $registro->contenedor->colorNombre ?? ucfirst($color) }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Punto especial
                                        </span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-star me-1"></i>+{{ $registro->puntos_obtenidos }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $registros->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Aún no has realizado ningún reciclaje</h5>
                    <a href="{{ route('clasificacion.index') }}" class="btn btn-success mt-2">
                        <i class="fas fa-camera me-2"></i>Clasificar residuo
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

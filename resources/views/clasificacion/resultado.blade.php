@extends('layouts.app')

@section('title', 'Resultado de Clasificación - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('clasificacion.index') }}">Clasificar</a></li>
    <li class="breadcrumb-item active">Resultado</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-check-circle text-success me-2"></i>
                Resultado de Clasificación
            </h2>
            <p class="text-muted">Residuos detectados en la imagen.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4 mb-4">
        @if(!empty($imagen))
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-image me-2"></i>Imagen</h5>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $imagen) }}" class="img-fluid rounded" alt="Imagen clasificada">
                </div>
            </div>
        </div>
        @endif

        <div class="{{ !empty($imagen) ? 'col-md-8' : 'col-12' }}">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Residuos Detectados</h5>
                </div>
                <div class="card-body p-0">
                    @if(count($resultados) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Tipo de Residuo</th>
                                        <th>Confianza</th>
                                        <th>Caneca</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($resultados as $r)
                                    <tr>
                                        <td class="fw-semibold">{{ $r['tipo'] }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 8px; width: 80px;">
                                                    <div class="progress-bar bg-success" style="width: {{ $r['confianza'] }}%"></div>
                                                </div>
                                                <span>{{ $r['confianza'] }}%</span>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $caneca = $r['caneca'] ?? null;
                                                if ($caneca) {
                                                    $colorClass = match($caneca) {
                                                        'blanco' => 'light text-dark border',
                                                        'verde' => 'success',
                                                        'negro' => 'dark',
                                                        default => 'secondary'
                                                    };
                                                    $label = match($caneca) {
                                                        'blanco' => 'BLANCA',
                                                        'verde' => 'VERDE',
                                                        'negro' => 'NEGRA',
                                                        default => strtoupper($caneca)
                                                    };
                                                }
                                            @endphp
                                            @if($caneca)
                                                <span class="badge bg-{{ $colorClass }}">
                                                    <i class="fas fa-trash me-1"></i>{{ $label }}
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>PUNTO ESPECIAL
                                                </span>
                                                <br><small class="text-muted">No depositar en caneca común. Entregar en punto autorizado.</small>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                            <p class="text-muted">No se detectaron residuos válidos.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('clasificacion.index') }}" class="btn btn-success btn-lg">
            <i class="fas fa-camera me-2"></i>Nueva Clasificación
        </a>
        <a href="{{ route('clasificacion.historial') }}" class="btn btn-outline-secondary btn-lg ms-2">
            <i class="fas fa-history me-2"></i>Ver Historial
        </a>
    </div>
</div>
@endsection

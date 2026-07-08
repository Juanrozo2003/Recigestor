@extends('admin.layouts.admin')
@section('page-title', 'Dashboard Admin')

@section('title', 'Panel de Administración - Recigestor')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h2 class="mb-0">
                        <i class="fas fa-crown me-2"></i>
                        {{ $mensajeBienvenida }}
                    </h2>
                    <p class="mb-0 mt-2 opacity-75">Panel de Administración</p>
                </div>
            </div>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-recycle fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold">{{ $totalReciclajes }}</h3>
                    <p class="text-muted mb-0">Total Reciclajes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold">{{ $totalPuntos }}</h3>
                    <p class="text-muted mb-0">Puntos Entregados</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold">{{ $totalUsuarios }}</h3>
                    <p class="text-muted mb-0">Usuarios Activos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center h-100 border-0">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">{{ $tasaClasificacion }}%</h3>
                    <p class="text-muted mb-0">Clasificación Exitosa</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Gráficos --}}
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Tendencia de Reciclajes</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTendencia" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Por Caneca</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartCanecas" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Por Tipo de Residuo</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartResiduos" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Top 5 Usuarios</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartUsuarios" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Últimos reciclajes --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Últimos Reciclajes</h5>
            <a href="{{ route('admin.historial.index') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
        </div>
        <div class="card-body p-0">
            @if($ultimosReciclajes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Usuario</th>
                                <th>Residuo</th>
                                <th>Caneca</th>
                                <th>Puntos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ultimosReciclajes as $registro)
                            <tr>
                                <td><small>{{ $registro->fecha->format('d/m/Y H:i') }}</small></td>
                                <td>{{ $registro->usuario->nombre ?? 'N/A' }}</td>
                                <td>{{ $registro->tipoResiduo->nombre ?? 'N/A' }}</td>
                                <td>
                                    @php $color = $registro->contenedor->color ?? 'secondary'; @endphp
                                    <span class="badge bg-{{ $color === 'blanco' ? 'light text-dark border' : ($color === 'verde' ? 'success' : 'dark') }}">
                                        {{ ucfirst($color) }}
                                    </span>
                                </td>
                                <td>
                                    @if($registro->puntos_obtenidos > 0)
                                        <span class="badge bg-warning text-dark">+{{ $registro->puntos_obtenidos }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>No hay reciclajes registrados aún</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tendencia
    new Chart(document.getElementById('chartTendencia'), {
        type: 'line',
        data: {
            labels: {!! json_encode($tendenciaMeses) !!},
            datasets: [{
                label: 'Reciclajes',
                data: {!! json_encode($tendenciaValores) !!},
                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Canecas
    new Chart(document.getElementById('chartCanecas'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($canecasNombres) !!},
            datasets: [{
                data: {!! json_encode($canecasValores) !!},
                backgroundColor: ['#ffffff', '#198754', '#343a40'],
                borderColor: ['#dee2e6', '#198754', '#343a40'],
                borderWidth: 2
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Residuos
    new Chart(document.getElementById('chartResiduos'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($residuosNombres) !!},
            datasets: [{
                label: 'Depósitos',
                data: {!! json_encode($residuosValores) !!},
                backgroundColor: '#198754'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y' }
    });

    // Usuarios top
    new Chart(document.getElementById('chartUsuarios'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($usuariosNombres) !!},
            datasets: [{
                label: 'Puntos',
                data: {!! json_encode($usuariosPuntos) !!},
                backgroundColor: '#ffc107'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
@endpush

@extends('layouts.app')

@section('title', 'Estadísticas - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item active">Estadísticas</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-chart-bar text-success me-2"></i>
                Estadísticas de Reciclaje
            </h2>
            <p class="text-muted">Visualiza tu progreso y contribución al medio ambiente.</p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Gráfico por tipo de residuo --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Por tipo de residuo</h5>
                </div>
                <div class="card-body">
                    @if($estadisticas['por_tipo_residuo']->count() > 0)
                        <canvas id="chart-tipo" height="250"></canvas>
                        <div class="mt-3 small text-muted">
                            @foreach($estadisticas['por_tipo_residuo'] as $item)
                                <span class="d-inline-block me-3">
                                    <span class="badge rounded-pill me-1" style="background: {{ [
                                        '#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6f42c1',
                                        '#fd7e14', '#20c997', '#e83e8c', '#6610f2', '#007bff'
                                    ][$loop->index % 10] }};">&nbsp;</span>
                                    {{ $item->nombre ?? 'N/A' }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-chart-pie fa-3x mb-3"></i>
                            <p>Aún no hay datos para mostrar</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Gráfico por mes --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Reciclajes por mes</h5>
                </div>
                <div class="card-body">
                    @if($estadisticas['por_mes']->count() > 0)
                        <canvas id="chart-mes" height="250"></canvas>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-chart-line fa-3x mb-3"></i>
                            <p>Aún no hay datos para mostrar</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Ranking --}}
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Ranking general</h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-4 text-center">
                            <div class="display-1 fw-bold text-success">{{ $estadisticas['ranking']['posicion'] }}</div>
                            <p class="text-muted mb-0">de {{ $estadisticas['ranking']['total_usuarios'] }} usuarios</p>
                            <span class="badge bg-success fs-6 mt-2">
                                <i class="fas fa-star me-1"></i>{{ Auth::user()->puntos_bienestar }} pts
                            </span>
                        </div>
                        <div class="col-md-8">
                            @if(count($estadisticas['ranking']['top10']) > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Usuario</th>
                                                <th class="text-end">Puntos</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($estadisticas['ranking']['top10'] as $index => $usr)
                                            <tr class="{{ $usr['nombre'] === Auth::user()->nombre ? 'table-success fw-bold' : '' }}">
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <i class="fas fa-user-circle me-1"></i>
                                                    {{ $usr['nombre'] }}
                                                    @if($usr['nombre'] === Auth::user()->nombre)
                                                        <span class="badge bg-success ms-1">Tú</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">{{ number_format($usr['puntos']) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if($estadisticas['por_tipo_residuo']->count() > 0)
        new Chart(document.getElementById('chart-tipo'), {
            type: 'pie',
            data: {
                labels: [
                    @foreach($estadisticas['por_tipo_residuo'] as $item)
                        '{{ $item->nombre ?? "N/A" }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($estadisticas['por_tipo_residuo'] as $item)
                            {{ $item->total }},
                        @endforeach
                    ],
                    backgroundColor: [
                        '#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6f42c1',
                        '#fd7e14', '#20c997', '#e83e8c', '#6610f2', '#007bff'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    @endif

    @if($estadisticas['por_mes']->count() > 0)
        new Chart(document.getElementById('chart-mes'), {
            type: 'bar',
            data: {
                labels: [
                    @foreach($estadisticas['por_mes'] as $item)
                        '{{ $item->mes ? \Carbon\Carbon::createFromFormat('Y-m', $item->mes)->format('M') : 'Sin datos' }} {{ $item->anio }}',
                    @endforeach
                ],
                datasets: [
                    {
                        label: 'Reciclajes',
                        data: [
                            @foreach($estadisticas['por_mes'] as $item)
                                {{ $item->total }},
                            @endforeach
                        ],
                        backgroundColor: '#28a745',
                        borderRadius: 6,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Puntos',
                        data: [
                            @foreach($estadisticas['por_mes'] as $item)
                                {{ $item->puntos }},
                            @endforeach
                        ],
                        backgroundColor: '#ffc107',
                        borderRadius: 6,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Reciclajes' },
                        position: 'left'
                    },
                    y1: {
                        beginAtZero: true,
                        title: { display: true, text: 'Puntos' },
                        position: 'right',
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    @endif
});
</script>
@endpush

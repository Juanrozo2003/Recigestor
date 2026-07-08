@extends('admin.layouts.admin')
@section('page-title', 'Auditoría del Sistema')

@section('title', 'Registro de Auditoria - Admin - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Auditoria</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-shield-alt text-success me-2"></i>
                Registro de Auditoria
            </h2>
            <p class="text-muted">Monitorea las actividades y ajustes realizados en el sistema.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="logs-tab" data-bs-toggle="tab" data-bs-target="#logs" type="button" role="tab">
                <i class="fas fa-sign-in-alt me-1"></i>Logs de Acceso
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="ajustes-tab" data-bs-toggle="tab" data-bs-target="#ajustes" type="button" role="tab">
                <i class="fas fa-sliders-h me-1"></i>Ajustes de Puntos
            </button>
        </li>
    </ul>

    <div class="tab-content border border-top-0 rounded-bottom p-4 bg-white shadow-sm">
        {{-- Tab 1: Logs de Acceso --}}
        <div class="tab-pane fade show active" id="logs" role="tabpanel">
            <form method="GET" action="{{ route('admin.auditoria.index') }}" class="row g-3 mb-4">
                <input type="hidden" name="tab" value="logs">
                <div class="col-md-3">
                    <label for="usuario_id" class="form-label fw-semibold">
                        <i class="fas fa-user me-1"></i>Usuario
                    </label>
                    <select name="usuario_id" id="usuario_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id }}" {{ request('usuario_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="buscar" class="form-label fw-semibold">
                        <i class="fas fa-search me-1"></i>Buscar
                    </label>
                    <input type="text" name="buscar" id="buscar" class="form-control" value="{{ request('buscar') }}" placeholder="Accion...">
                </div>
                <div class="col-md-2">
                    <label for="fecha_desde" class="form-label fw-semibold">Desde</label>
                    <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}">
                </div>
                <div class="col-md-2">
                    <label for="fecha_hasta" class="form-label fw-semibold">Hasta</label>
                    <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-filter me-1"></i>Filtrar
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Accion</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td class="align-middle">
                                <small>{{ $log->created_at->format('d/m/Y H:i:s') }}</small>
                            </td>
                            <td class="align-middle">
                                <span class="fw-semibold">{{ $log->user->nombre ?? 'Sistema' }}</span>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-info">{{ $log->accion }}</span>
                            </td>
                            <td class="align-middle">
                                <code>{{ $log->ip ?? 'N/A' }}</code>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">No hay registros de acceso.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $logs->withQueryString()->links() }}
            </div>
        </div>

        {{-- Tab 2: Ajustes de Puntos --}}
        <div class="tab-pane fade" id="ajustes" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Usuario</th>
                            <th>Admin</th>
                            <th>Tipo</th>
                            <th>Puntos Anteriores</th>
                            <th>Cambio</th>
                            <th>Nuevos</th>
                            <th>Motivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ajustes as $ajuste)
                        <tr>
                            <td class="align-middle">
                                <small>{{ $ajuste->created_at->format('d/m/Y H:i:s') }}</small>
                            </td>
                            <td class="align-middle">
                                <span class="fw-semibold">{{ $ajuste->usuario->nombre ?? 'N/A' }}</span>
                            </td>
                            <td class="align-middle">
                                {{ $ajuste->admin->nombre ?? 'Sistema' }}
                            </td>
                            <td class="align-middle">
                                @if($ajuste->tipo === 'suma')
                                    <span class="badge bg-success"><i class="fas fa-plus me-1"></i>Suma</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-minus me-1"></i>Resta</span>
                                @endif
                            </td>
                            <td class="align-middle">{{ $ajuste->puntos_anteriores }}</td>
                            <td class="align-middle">
                                @if($ajuste->tipo === 'suma')
                                    <span class="text-success fw-bold">+{{ $ajuste->puntos_modificados }}</span>
                                @else
                                    <span class="text-danger fw-bold">-{{ $ajuste->puntos_modificados }}</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-primary">{{ $ajuste->puntos_nuevos }}</span>
                            </td>
                            <td class="align-middle">
                                <small class="text-muted">{{ $ajuste->motivo ?? '-' }}</small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">No hay ajustes de puntos registrados.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $ajustes->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

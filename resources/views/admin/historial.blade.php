@extends('admin.layouts.admin')
@section('page-title', 'Historial de Reciclajes')

@section('title', 'Historial de Reciclaje - Admin - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Historial de Reciclaje</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">
                    <i class="fas fa-history text-success me-2"></i>
                    Historial de Reciclaje
                </h2>
                <p class="text-muted">Todos los registros de reciclaje de todos los usuarios.</p>
            </div>
            <div>
                <a href="{{ route('admin.historial.exportar') }}?{{ http_build_query(request()->except('page')) }}" class="btn btn-outline-success">
                    <i class="fas fa-file-csv me-1"></i>Exportar CSV
                </a>
            </div>
        </div>
    </div>

    {{-- Filtros Avanzados --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filtros de Busqueda
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.historial.index') }}" id="filtrosForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="usuario_id" class="form-label fw-semibold">
                            <i class="fas fa-user me-1"></i>Usuario
                        </label>
                        <select name="usuario_id" id="usuario_id" class="form-select">
                            <option value="">Todos los usuarios</option>
                            @foreach($usuarios as $u)
                                <option value="{{ $u->id }}" {{ request('usuario_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->nombre }} ({{ $u->correo }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="tipo_residuo" class="form-label fw-semibold">
                            <i class="fas fa-tag me-1"></i>Tipo de Residuo
                        </label>
                        <select name="tipo_residuo" id="tipo_residuo" class="form-select">
                            <option value="">Todos los tipos</option>
                            @foreach($tiposResiduo as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo_residuo') == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="contenedor" class="form-label fw-semibold">
                            <i class="fas fa-trash me-1"></i>Contenedor
                        </label>
                        <select name="contenedor" id="contenedor" class="form-select">
                            <option value="">Todos los contenedores</option>
                            @foreach($contenedores as $c)
                                <option value="{{ $c->id }}" {{ request('contenedor') == $c->id ? 'selected' : '' }}>
                                    {{ ucfirst($c->color) }} - {{ $c->descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="jornada" class="form-label fw-semibold">
                            <i class="fas fa-clock me-1"></i>Jornada
                        </label>
                        <select name="jornada" id="jornada" class="form-select">
                            <option value="">Todas</option>
                            @foreach(App\Models\Usuario::JORNADA_MAP as $value => $label)
                                <option value="{{ $value }}" {{ request('jornada') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="fecha_desde" class="form-label fw-semibold">
                            <i class="fas fa-calendar me-1"></i>Fecha Desde
                        </label>
                        <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="fecha_hasta" class="form-label fw-semibold">
                            <i class="fas fa-calendar me-1"></i>Fecha Hasta
                        </label>
                        <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="carrera" class="form-label fw-semibold">
                            <i class="fas fa-graduation-cap me-1"></i>Carrera
                        </label>
                        <select name="carrera" id="carrera" class="form-select">
                            <option value="">Todas</option>
                            @foreach(App\Models\Usuario::CARRERAS as $carrera)
                                <option value="{{ $carrera }}" {{ request('carrera') === $carrera ? 'selected' : '' }}>
                                    {{ $carrera }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success flex-fill">
                            <i class="fas fa-filter me-1"></i>Filtrar
                        </button>
                        <a href="{{ route('admin.historial.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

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
                                <th>Usuario</th>
                                <th>Residuo</th>
                                <th>Caneca</th>
                                <th>Puntos</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registros as $registro)
                            <tr>
                                <td class="align-middle">
                                    <small>{{ $registro->fecha->format('d/m/Y H:i') }}</small>
                                </td>
                                <td class="align-middle">
                                    <span class="fw-semibold">{{ $registro->usuario->nombre ?? 'N/A' }}</span>
                                    <br><small class="text-muted">{{ $registro->usuario->correo ?? '' }}</small>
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
                                <td class="align-middle">
                                    <small class="text-muted">{{ $registro->observaciones ?? '-' }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $registros->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No hay registros de reciclaje</h5>
                    <p class="text-muted">Ajusta los filtros o espera a que los usuarios registren reciclajes.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

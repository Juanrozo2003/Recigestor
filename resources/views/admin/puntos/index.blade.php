@extends('admin.layouts.admin')
@section('page-title', 'Gestión de Puntos')

@section('title', 'Gestión de Puntos de Bienestar - Recigestor')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm bg-success text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">
                            <i class="fas fa-star me-2"></i>
                            Gestión de Puntos de Bienestar
                        </h2>
                        <p class="mb-0 mt-1 opacity-75">Administra los puntos de los usuarios</p>
                    </div>
                    <a href="{{ route('admin.puntos.configuracion') }}" class="btn btn-light">
                        <i class="fas fa-cog me-1"></i> Configuración
                    </a>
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.puntos.index') }}">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o correo..." value="{{ request('buscar') }}">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-filter me-1"></i> Buscar
                    </button>
                    @if(request('buscar'))
                        <a href="{{ route('admin.puntos.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Usuarios</h5>
            <span class="badge bg-success fs-6">{{ $usuarios->total() }} resultados</span>
        </div>
        <div class="card-body p-0">
            @if($usuarios->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th class="text-center">Puntos Actuales</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($usuarios as $usuario)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; font-weight: 600;">
                                            {{ strtoupper(substr($usuario->nombre, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold">{{ $usuario->nombre }}</span>
                                    </div>
                                </td>
                                <td class="text-muted">{{ $usuario->correo }}</td>
                                <td class="text-center">
                                    <span class="badge bg-warning text-dark fs-6">
                                        <i class="fas fa-star me-1"></i>{{ $usuario->puntos_bienestar ?? 0 }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalAjustar"
                                            data-id="{{ $usuario->id }}"
                                            data-nombre="{{ $usuario->nombre }}"
                                            data-puntos="{{ $usuario->puntos_bienestar ?? 0 }}"
                                            title="Ajustar puntos">
                                        <i class="fas fa-sliders-h"></i> Ajustar
                                    </button>
                                    <a href="{{ route('admin.historial.index') }}?usuario_id={{ $usuario->id }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Ver historial">
                                        <i class="fas fa-history"></i> Historial
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-search fa-3x mb-3 d-block"></i>
                    <p>No se encontraron usuarios</p>
                </div>
            @endif
        </div>
        @if($usuarios->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">
                {{ $usuarios->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="modalAjustar" tabindex="-1" aria-labelledby="modalAjustarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formAjustar" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalAjustarLabel">
                        <i class="fas fa-sliders-h me-2"></i>Ajustar Puntos
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Usuario</label>
                        <input type="text" id="modal-usuario-nombre" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Puntos actuales</label>
                        <input type="text" id="modal-puntos-actuales" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipo de ajuste</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipo" id="tipoSuma" value="suma" checked>
                                <label class="form-check-label" for="tipoSuma">
                                    <i class="fas fa-plus-circle text-success me-1"></i> Suma
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipo" id="tipoResta" value="resta">
                                <label class="form-check-label" for="tipoResta">
                                    <i class="fas fa-minus-circle text-danger me-1"></i> Resta
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="puntos" class="form-label fw-semibold">Puntos</label>
                        <input type="number" name="puntos" id="puntos" class="form-control" min="1" required placeholder="Cantidad de puntos">
                    </div>
                    <div class="mb-3">
                        <label for="motivo" class="form-label fw-semibold">Motivo <span class="text-danger">*</span></label>
                        <input type="text" name="motivo" id="motivo" class="form-control" required placeholder="Motivo del ajuste">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-1"></i> Aplicar Ajuste
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modalAjustar');
    modal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const userId = button.getAttribute('data-id');
        const nombre = button.getAttribute('data-nombre');
        const puntos = button.getAttribute('data-puntos');

        document.getElementById('modal-usuario-nombre').value = nombre;
        document.getElementById('modal-puntos-actuales').value = puntos + ' puntos';
        document.getElementById('formAjustar').action = '{{ url("admin/puntos") }}/' + userId + '/ajustar';
    });

    document.getElementById('formAjustar').addEventListener('submit', function(e) {
        const puntos = document.getElementById('puntos').value;
        const motivo = document.getElementById('motivo').value;
        if (!puntos || parseInt(puntos) <= 0) {
            e.preventDefault();
            alert('Por favor ingresa una cantidad válida de puntos.');
        }
        if (!motivo.trim()) {
            e.preventDefault();
            alert('El motivo es obligatorio.');
        }
    });
});
</script>
@endpush

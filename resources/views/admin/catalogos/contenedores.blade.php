@extends('admin.layouts.admin')
@section('page-title', 'Contenedores')

@section('title', 'Gestion de Contenedores - Admin - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Contenedores</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-trash-alt text-success me-2"></i>
                Gestion de Contenedores
            </h2>
            <p class="text-muted">Administra los contenedores de reciclaje y sus residuos asociados.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Contenedores Registrados</h5>
                    <span class="badge bg-light text-dark">{{ $contenedores->count() }} registros</span>
                </div>
                <div class="card-body p-0">
                    @if($contenedores->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Color</th>
                                        <th>Descripcion</th>
                                        <th>Puntos Base</th>
                                        <th>Residuos Asociados</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($contenedores as $contenedor)
                                    <tr>
                                        <td class="align-middle">
                                            @php
                                                $colorBadge = match($contenedor->color) {
                                                    'blanco' => 'light text-dark border',
                                                    'verde' => 'success',
                                                    'negro' => 'dark',
                                                    default => 'secondary',
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $colorBadge }} fs-6">
                                                <i class="fas fa-trash me-1"></i>
                                                {{ ucfirst($contenedor->color) }}
                                            </span>
                                        </td>
                                        <td class="align-middle">{{ $contenedor->descripcion }}</td>
                                        <td class="align-middle">
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-star me-1"></i>{{ $contenedor->puntos_base }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            @if($contenedor->tiposResiduo->count() > 0)
                                                @foreach($contenedor->tiposResiduo as $tipo)
                                                    <span class="badge bg-info me-1">{{ $tipo->nombre }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted"><i class="fas fa-minus"></i> Ninguno</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editContenedor{{ $contenedor->id }}" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.catalogos.contenedores.destroy', $contenedor->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Estas seguro de eliminar este contenedor?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Editar Contenedor -->
                                    <div class="modal fade" id="editContenedor{{ $contenedor->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.catalogos.contenedores.update', $contenedor->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar Contenedor</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="color_edit_{{ $contenedor->id }}" class="form-label fw-semibold">Color</label>
                                                            <select name="color" id="color_edit_{{ $contenedor->id }}" class="form-select" required>
                                                                <option value="blanco" {{ $contenedor->color === 'blanco' ? 'selected' : '' }}>Blanco</option>
                                                                <option value="verde" {{ $contenedor->color === 'verde' ? 'selected' : '' }}>Verde</option>
                                                                <option value="negro" {{ $contenedor->color === 'negro' ? 'selected' : '' }}>Negro</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="descripcion_edit_{{ $contenedor->id }}" class="form-label fw-semibold">Descripcion</label>
                                                            <input type="text" name="descripcion" id="descripcion_edit_{{ $contenedor->id }}" class="form-control" value="{{ $contenedor->descripcion }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="puntos_base_edit_{{ $contenedor->id }}" class="form-label fw-semibold">Puntos Base</label>
                                                            <input type="number" name="puntos_base" id="puntos_base_edit_{{ $contenedor->id }}" class="form-control" value="{{ $contenedor->puntos_base }}" min="0" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Residuos Asociados</label>
                                                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                                                @foreach($tiposResiduo as $tipo)
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" name="residuos[]" value="{{ $tipo->id }}" id="tipo_edit_{{ $contenedor->id }}_{{ $tipo->id }}" {{ $contenedor->tiposResiduo->contains($tipo->id) ? 'checked' : '' }}>
                                                                        <label class="form-check-label" for="tipo_edit_{{ $contenedor->id }}_{{ $tipo->id }}">
                                                                            {{ $tipo->nombre }}
                                                                        </label>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Guardar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay contenedores registrados</h5>
                            <p class="text-muted">Crea uno nuevo usando el formulario de la derecha.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Nuevo Contenedor</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.catalogos.contenedores.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="color" class="form-label fw-semibold">Color <span class="text-danger">*</span></label>
                            <select name="color" id="color" class="form-select" required>
                                <option value="">Seleccione un color...</option>
                                <option value="blanco" {{ old('color') === 'blanco' ? 'selected' : '' }}>Blanco</option>
                                <option value="verde" {{ old('color') === 'verde' ? 'selected' : '' }}>Verde</option>
                                <option value="negro" {{ old('color') === 'negro' ? 'selected' : '' }}>Negro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label fw-semibold">Descripcion <span class="text-danger">*</span></label>
                            <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ old('descripcion') }}" required placeholder="Ej: Carton, papel, plastico...">
                        </div>
                        <div class="mb-3">
                            <label for="puntos_base" class="form-label fw-semibold">Puntos Base <span class="text-danger">*</span></label>
                            <input type="number" name="puntos_base" id="puntos_base" class="form-control" value="{{ old('puntos_base', 10) }}" min="0" required>
                            <small class="text-muted">Puntos que otorga por cada deposito.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Residuos Asociados</label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                @foreach($tiposResiduo as $tipo)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="residuos[]" value="{{ $tipo->id }}" id="tipo_{{ $tipo->id }}" {{ in_array($tipo->id, old('residuos', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tipo_{{ $tipo->id }}">
                                            {{ $tipo->nombre }}
                                        </label>
                                    </div>
                                @endforeach
                                @if($tiposResiduo->isEmpty())
                                    <p class="text-muted mb-0"><i class="fas fa-info-circle me-1"></i>No hay tipos de residuo disponibles.</p>
                                @endif
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-plus me-1"></i>Crear Contenedor
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

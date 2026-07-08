@extends('admin.layouts.admin')
@section('page-title', 'Tipos de Residuo')

@section('title', 'Gestion de Tipos de Residuo - Admin - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Tipos de Residuo</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-tags text-success me-2"></i>
                Gestion de Tipos de Residuo
            </h2>
            <p class="text-muted">Administra los tipos de residuos registrados en el sistema.</p>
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
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Tipos Registrados</h5>
                    <span class="badge bg-light text-dark">{{ $tipos->count() }} registros</span>
                </div>
                <div class="card-body p-0">
                    @if($tipos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Clase YOLO</th>
                                        <th>Contenedores Asociados</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tipos as $tipo)
                                    <tr>
                                        <td class="align-middle fw-semibold">{{ $tipo->nombre }}</td>
                                        <td class="align-middle">
                                            <code>{{ $tipo->clase_yolo ?? 'N/A' }}</code>
                                        </td>
                                        <td class="align-middle">
                                            @if($tipo->contenedores->count() > 0)
                                                @foreach($tipo->contenedores as $contenedor)
                                                    @php $color = $contenedor->color; @endphp
                                                    <span class="badge bg-{{ $color === 'blanco' ? 'light text-dark border' : ($color === 'verde' ? 'success' : 'dark') }} me-1">
                                                        {{ ucfirst($color) }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="text-muted"><i class="fas fa-minus"></i></span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $tipo->id }}" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.catalogos.tipos.destroy', $tipo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Estas seguro de eliminar este tipo de residuo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Editar -->
                                    <div class="modal fade" id="editModal{{ $tipo->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.catalogos.tipos.update', $tipo->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar Tipo</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="nombre_edit_{{ $tipo->id }}" class="form-label fw-semibold">Nombre</label>
                                                            <input type="text" name="nombre" id="nombre_edit_{{ $tipo->id }}" class="form-control" value="{{ $tipo->nombre }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="clase_yolo_edit_{{ $tipo->id }}" class="form-label fw-semibold">Clase YOLO</label>
                                                            <input type="text" name="clase_yolo" id="clase_yolo_edit_{{ $tipo->id }}" class="form-control" value="{{ $tipo->clase_yolo }}">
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
                            <h5 class="text-muted">No hay tipos de residuo registrados</h5>
                            <p class="text-muted">Crea uno nuevo usando el formulario de la derecha.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Nuevo Tipo de Residuo</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.catalogos.tipos.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required placeholder="Ej: Plastico, Papel, Vidrio...">
                        </div>
                        <div class="mb-3">
                            <label for="clase_yolo" class="form-label fw-semibold">Clase YOLO</label>
                            <input type="text" name="clase_yolo" id="clase_yolo" class="form-control" value="{{ old('clase_yolo') }}" placeholder="Ej: bottle, paper...">
                            <small class="text-muted">Clase del modelo YOLO para deteccion automatica.</small>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-plus me-1"></i>Crear Tipo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

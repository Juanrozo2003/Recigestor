@extends('admin.layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>Gestión de Usuarios</h4>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Crear Usuario
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="buscar" placeholder="Buscar por nombre o correo..." value="{{ request('buscar') }}">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="rol">
                    <option value="">Todos los roles</option>
                    <option value="root" {{ request('rol') === 'root' ? 'selected' : '' }}>Root</option>
                    <option value="auxiliar" {{ request('rol') === 'auxiliar' ? 'selected' : '' }}>Auxiliar</option>
                    <option value="docente" {{ request('rol') === 'docente' ? 'selected' : '' }}>Docente</option>
                    <option value="user" {{ request('rol') === 'user' ? 'selected' : '' }}>Estudiante</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="activo">
                    <option value="">Todos los estados</option>
                    <option value="1" {{ request('activo') === '1' ? 'selected' : '' }}>Activos</option>
                    <option value="0" {{ request('activo') === '0' ? 'selected' : '' }}>Inactivos</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Puntos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td class="fw-semibold">{{ $usuario->nombre }}</td>
                            <td>{{ $usuario->correo }}</td>
                            <td>
                                @switch($usuario->rol)
                                    @case('root')
                                        <span class="badge bg-danger">Root</span>
                                        @break
                                    @case('auxiliar')
                                        <span class="badge bg-warning text-dark">Auxiliar</span>
                                        @break
                                    @case('docente')
                                        <span class="badge bg-info text-dark">Docente</span>
                                        @break
                                    @default
                                        <span class="badge bg-success">Estudiante</span>
                                @endswitch
                            </td>
                            <td>
                                @if($usuario->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td>{{ $usuario->puntos_bienestar ?? 0 }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    @can('edit-user', $usuario)
                                    <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @endcan

                                    @can('edit-user', $usuario)
                                    @if(auth()->user()->isRoot() || !in_array($usuario->rol, ['root', 'auxiliar']))
                                    <form method="POST" action="{{ route('admin.usuarios.toggle', $usuario) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-{{ $usuario->activo ? 'warning' : 'success' }}" title="{{ $usuario->activo ? 'Desactivar' : 'Activar' }}">
                                            <i class="bi bi-{{ $usuario->activo ? 'pause-circle' : 'play-circle' }}"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @endcan

                                    @can('delete-user', $usuario)
                                    <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este usuario permanentemente?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($usuarios->hasPages())
    <div class="card-footer">
        {{ $usuarios->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection

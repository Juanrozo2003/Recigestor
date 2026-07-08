@extends('admin.layouts.admin')

@section('title', 'Editar Usuario')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-person-gear me-2"></i>Editar: {{ $usuario->nombre }}</h4>
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.usuarios.update', $usuario) }}">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Información Personal</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                           id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required>
                    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control @error('telefono') is-invalid @enderror"
                           id="telefono" name="telefono" value="{{ old('telefono', $usuario->telefono) }}">
                    @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                @if(auth()->user()->isRoot())
                <div class="col-md-6 mb-3">
                    <label for="correo" class="form-label">Correo <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('correo') is-invalid @enderror"
                           id="correo" name="correo" value="{{ old('correo', $usuario->correo) }}" required>
                    @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="rol" class="form-label">Rol <span class="text-danger">*</span></label>
                    <select class="form-select @error('rol') is-invalid @enderror" id="rol" name="rol" required>
                        @foreach($roles as $rol)
                            <option value="{{ $rol }}" {{ old('rol', $usuario->rol) === $rol ? 'selected' : '' }}>
                                {{ ucfirst($rol) }}
                            </option>
                        @endforeach
                    </select>
                    @error('rol') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="carrera" class="form-label">Carrera</label>
                    <select class="form-select @error('carrera') is-invalid @enderror" id="carrera" name="carrera">
                        <option value="">Seleccionar carrera...</option>
                        @foreach(App\Models\Usuario::CARRERAS as $carrera)
                            <option value="{{ $carrera }}" {{ old('carrera', $usuario->carrera) == $carrera ? 'selected' : '' }}>
                                {{ $carrera }}
                            </option>
                        @endforeach
                    </select>
                    @error('carrera') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Cambiar Contraseña</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="new_password" class="form-label">Nueva Contraseña</label>
                    <input type="password" class="form-control @error('new_password') is-invalid @enderror"
                           id="new_password" name="new_password" placeholder="Dejar vacío para no cambiar">
                    @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="new_password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
                    <input type="password" class="form-control"
                           id="new_password_confirmation" name="new_password_confirmation">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Información Académica</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="semestre" class="form-label">Semestre</label>
                    <select class="form-select @error('semestre') is-invalid @enderror" id="semestre" name="semestre">
                        <option value="">Seleccionar...</option>
                        @foreach(App\Models\Usuario::SEMESTRES as $semestre)
                            <option value="{{ $semestre }}" {{ old('semestre', $usuario->semestre) == $semestre ? 'selected' : '' }}>{{ $semestre }}°</option>
                        @endforeach
                    </select>
                    @error('semestre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="jornada" class="form-label">Jornada</label>
                    <select class="form-select @error('jornada') is-invalid @enderror" id="jornada" name="jornada">
                        <option value="">Seleccionar...</option>
                        @foreach(App\Models\Usuario::JORNADA_MAP as $value => $label)
                            <option value="{{ $value }}" {{ old('jornada', $usuario->jornada) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('jornada') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>Guardar Cambios
        </button>
    </div>
</form>
@endsection

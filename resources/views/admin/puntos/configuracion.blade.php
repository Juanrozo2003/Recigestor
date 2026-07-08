@extends('admin.layouts.admin')
@section('page-title', 'Configuración de Puntos')

@section('title', 'Configuración de Puntos - Recigestor')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <a href="{{ route('admin.puntos.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left me-1"></i> Volver a Gestión de Puntos
            </a>
            <div class="card shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h2 class="mb-0">
                        <i class="fas fa-cog me-2"></i>
                        Configuración de Puntos
                    </h2>
                    <p class="mb-0 mt-1 opacity-75">Define cuántos puntos se otorgan por ciclo de reciclaje</p>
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Por favor corrige los siguientes errores:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-sliders-h me-2"></i>Parámetros del Sistema</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.puntos.config.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card h-100 border-success">
                                    <div class="card-body text-center">
                                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                            <i class="fas fa-recycle fa-2x"></i>
                                        </div>
                                        <h5 class="card-title fw-bold">Depósitos por Ciclo</h5>
                                        <p class="text-muted">Número máximo de depósitos que un usuario puede realizar por ciclo.</p>
                                        <div class="form-floating mt-3">
                                            <input type="number"
                                                   name="depositos_por_ciclo"
                                                   id="depositos_por_ciclo"
                                                   class="form-control form-control-lg text-center"
                                                   value="{{ old('depositos_por_ciclo', $configs['depositos_por_ciclo'] ?? 10) }}"
                                                   min="1"
                                                   required>
                                            <label for="depositos_por_ciclo">Depósitos por Ciclo</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100 border-warning">
                                    <div class="card-body text-center">
                                        <div class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                            <i class="fas fa-star fa-2x"></i>
                                        </div>
                                        <h5 class="card-title fw-bold">Puntos por Ciclo</h5>
                                        <p class="text-muted">Número de puntos que recibe el usuario al completar un ciclo.</p>
                                        <div class="form-floating mt-3">
                                            <input type="number"
                                                   name="puntos_por_ciclo"
                                                   id="puntos_por_ciclo"
                                                   class="form-control form-control-lg text-center"
                                                   value="{{ old('puntos_por_ciclo', $configs['puntos_por_ciclo'] ?? 100) }}"
                                                   min="1"
                                                   required>
                                            <label for="puntos_por_ciclo">Puntos por Ciclo</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-center gap-3">
                            <a href="{{ route('admin.puntos.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save me-1"></i> Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

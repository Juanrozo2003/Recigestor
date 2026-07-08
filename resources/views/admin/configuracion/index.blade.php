@extends('admin.layouts.admin')
@section('page-title', 'Configuración del Sistema')

@section('title', 'Configuracion del Sistema - Admin - Recigestor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">Configuracion</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="fas fa-cog text-success me-2"></i>
                Configuracion del Sistema
            </h2>
            <p class="text-muted">Administra los parametros generales del sistema Recigestor.</p>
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

    @if(count($configs) > 0)
    <form action="{{ route('admin.configuracion.update') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Card 1: Reglas de Puntos --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-recycle me-2"></i>Reglas de Puntos</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number"
                                   name="depositos_por_ciclo"
                                   id="depositos_por_ciclo"
                                   class="form-control"
                                   value="{{ $configs['depositos_por_ciclo'] ?? '' }}"
                                   step="1" min="1" required>
                            <label for="depositos_por_ciclo" data-bs-toggle="tooltip" data-bs-placement="right" title="Numero de veces que el usuario debe reciclar en una misma caneca para ganar 1 punto de bienestar.">
                                Depositos por Ciclo <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number"
                                   name="puntos_por_ciclo"
                                   id="puntos_por_ciclo"
                                   class="form-control"
                                   value="{{ $configs['puntos_por_ciclo'] ?? '' }}"
                                   step="1" min="1" required>
                            <label for="puntos_por_ciclo" data-bs-toggle="tooltip" data-bs-placement="right" title="Cantidad de puntos que se otorgan al completar el ciclo. Puede ajustarse a 2 o 3 en el futuro.">
                                Puntos por Ciclo <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Inteligencia Artificial --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-robot me-2"></i>Inteligencia Artificial (IA)</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number"
                                   name="min_confidence_threshold"
                                   id="min_confidence_threshold"
                                   class="form-control"
                                   value="{{ $configs['min_confidence_threshold'] ?? '' }}"
                                   step="0.01" min="0" max="1" required>
                            <label for="min_confidence_threshold" data-bs-toggle="tooltip" data-bs-placement="right" title="Porcentaje (0.5 = 50%) minimo que la IA debe tener para aceptar una clasificacion. Si la IA duda, el sistema rechaza el residuo.">
                                Umbral de Confianza Minimo <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                        <small class="text-muted">Rango: 0.00 a 1.00 (ej: 0.50 = 50%)</small>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text"
                                   name="roboflow_api_url"
                                   id="roboflow_api_url"
                                   class="form-control"
                                   value="{{ $configs['roboflow_api_url'] ?? '' }}"
                                   required>
                            <label for="roboflow_api_url" data-bs-toggle="tooltip" data-bs-placement="right" title="URL tecnica a la que el servidor envia las fotos para que la IA las analice (Roboflow).">
                                URL del API de Roboflow <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Horario y Limites Operativos --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-building me-2"></i>Horario y Limites Operativos</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="time"
                                   name="operational_hours_start"
                                   id="operational_hours_start"
                                   class="form-control"
                                   value="{{ $configs['operational_hours_start'] ?? '' }}"
                                   required>
                            <label for="operational_hours_start" data-bs-toggle="tooltip" data-bs-placement="right" title="Hora a partir de la cual se permite reciclar. Util para puntos fisicos con horario de atencion.">
                                Hora de Inicio <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="time"
                                   name="operational_hours_end"
                                   id="operational_hours_end"
                                   class="form-control"
                                   value="{{ $configs['operational_hours_end'] ?? '' }}"
                                   required>
                            <label for="operational_hours_end" data-bs-toggle="tooltip" data-bs-placement="right" title="Hora limite para reciclar. Evita reciclajes en horario no autorizado.">
                                Hora de Fin <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="number"
                                   name="max_daily_deposits"
                                   id="max_daily_deposits"
                                   class="form-control"
                                   value="{{ $configs['max_daily_deposits'] ?? '' }}"
                                   step="1" min="1" required>
                            <label for="max_daily_deposits" data-bs-toggle="tooltip" data-bs-placement="right" title="Limite de reciclajes por dia por usuario. Evita abusos o bots. Ej: 20.">
                                Max Depositos Diarios <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-floating">
                            <input type="text"
                                   name="system_name"
                                   id="system_name"
                                   class="form-control"
                                   value="{{ $configs['system_name'] ?? '' }}"
                                   required>
                            <label for="system_name" data-bs-toggle="tooltip" data-bs-placement="right" title="Nombre del sistema que se muestra en el titulo de la pestana del navegador.">
                                Nombre del Sistema <i class="fas fa-question-circle ms-1 text-muted"></i>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Advertencia y boton Guardar --}}
        <div class="alert alert-warning mb-3">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Los cambios realizados afectan la configuracion global del sistema. Asegurate de revisar los valores antes de guardar.
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-success btn-lg">
                <i class="fas fa-save me-1"></i>Guardar Configuracion
            </button>
        </div>
    </form>

    @else
        <div class="text-center py-4">
            <i class="fas fa-cog fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No hay configuraciones registradas</h5>
            <p class="text-muted">Los parametros del sistema apareceran aqui cuando esten definidos.</p>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (el) { new bootstrap.Tooltip(el); });
    });
</script>
@endsection

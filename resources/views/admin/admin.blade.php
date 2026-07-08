{{-- resources/views/admin/admin.blade.php --}}
@extends('admin.layouts.admin')
@section('page-title', 'Panel de Administración')

@section('title', 'Panel de Administración - Recigestor')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4 bg-primary text-white">
                <div class="card-body">
                    <h2 class="mb-0">
                        <i class="fas fa-crown"></i> 
                        {{ $mensajeBienvenida }}
                    </h2>
                    <p class="mb-0 mt-2">Panel de Administración</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Estadísticas Generales --}}
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h3 class="card-title">Usuarios Totales</h3>
                    <p class="display-4">{{ App\Models\Usuario::count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="fas fa-recycle fa-3x text-success mb-3"></i>
                    <h3 class="card-title">Reciclajes Totales</h3>
                    <p class="display-4">{{ App\Models\RegistroReciclaje::count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h3 class="card-title">Puntos Totales</h3>
                    <p class="display-4">{{ App\Models\Usuario::sum('puntos_bienestar') }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h3 class="card-title">Puntos Totales</h3>
                    <p class="display-4">{{ App\Models\Usuario::sum('puntos_bienestar') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Menú de Administración --}}
    <div class="row mt-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h4 class="mb-0">
                        <i class="fas fa-tools text-primary"></i> 
                        Herramientas de Administración
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-primary w-100 py-3">
                                <i class="fas fa-users fa-2x mb-2"></i><br>
                                Gestionar Usuarios
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-success w-100 py-3">
                                <i class="fas fa-chart-line fa-2x mb-2"></i><br>
                                Ver Estadísticas
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.historial.index') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="fas fa-history fa-2x mb-2"></i><br>
                                Historial General
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-warning w-100 py-3">
                                <i class="fas fa-cog fa-2x mb-2"></i><br>
                                Configuración
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
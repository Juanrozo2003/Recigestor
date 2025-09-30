@extends('layouts.app')

@section('title', 'Perfil de Usuario')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center">Mi Perfil</h2>

    <div class="card animate__animated animate__fadeIn">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
            <p><strong>Correo:</strong> {{ $usuario->correo }}</p>
            <p><strong>Teléfono:</strong> {{ $usuario->telefono }}</p>
            <p><strong>Rol:</strong> {{ ucfirst($usuario->rol) }}</p>
            <p><strong>Puntos de Bienestar:</strong> {{ $usuario->puntos_acumulados }}</p>
            <p><strong>Fecha de Registro:</strong> {{ \Carbon\Carbon::parse($usuario->fecha_registro)->format('d/m/Y') }}</p>
        </div>

        <div class="card-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div>
                <a href="{{ route('clasificacion') }}" class="btn btn-green btn-sm">Ver Clasificación de Residuos</a>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm mt-3 mt-md-0">Cerrar sesión</button>
            </form>
        </div>
    </div>
</div>
@endsection

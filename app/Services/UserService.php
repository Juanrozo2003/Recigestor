<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private AuditService $audit
    ) {}

    public function crear(array $data): Usuario
    {
        if (isset($data['new_password'])) {
            $data['clave'] = Hash::make($data['new_password']);
            unset($data['new_password']);
        }

        $usuario = Usuario::create($data);
        $this->audit->logCustom('user_created', "Usuario creado: {$usuario->nombre}", $usuario);
        return $usuario;
    }

    public function actualizar(Usuario $usuario, array $data): Usuario
    {
        $oldData = $usuario->toArray();

        if (isset($data['new_password'])) {
            $data['clave'] = Hash::make($data['new_password']);
            unset($data['new_password']);
        }

        $usuario->update($data);
        $this->audit->log('user_updated', $oldData, $usuario->toArray(), $usuario);
        return $usuario;
    }

    public function cambiarContrasena(Usuario $usuario, string $nuevaClave): void
    {
        $usuario->update(['clave' => Hash::make($nuevaClave)]);
        $this->audit->logCustom('password_changed', "Contraseña cambiada para: {$usuario->nombre}", $usuario);
    }

    public function toggleActivo(Usuario $usuario): Usuario
    {
        $usuario->activo = !$usuario->activo;
        $usuario->save();
        $estado = $usuario->activo ? 'activado' : 'desactivado';
        $this->audit->logCustom("user_{$estado}", "Usuario {$estado}: {$usuario->nombre}", $usuario);
        return $usuario;
    }

    public function asignarRol(Usuario $usuario, string $nuevoRol): Usuario
    {
        $rolAnterior = $usuario->rol;
        $usuario->rol = $nuevoRol;
        $usuario->save();
        $this->audit->log('role_changed', ['rol' => $rolAnterior], ['rol' => $nuevoRol], $usuario);
        return $usuario;
    }
}

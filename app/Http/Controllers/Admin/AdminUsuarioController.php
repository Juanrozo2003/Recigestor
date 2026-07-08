<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Services\UserService;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Http\Request;

class AdminUsuarioController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function index(Request $request)
    {
        $query = Usuario::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'LIKE', "%{$buscar}%")
                  ->orWhere('correo', 'LIKE', "%{$buscar}%");
            });
        }

        if ($request->filled('rol')) {
            $query->where('rol', $request->rol);
        }

        if ($request->filled('activo')) {
            $query->where('activo', $request->activo === '1');
        }

        $usuarios = $query->orderBy('nombre')->paginate(15);

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $isAdmin = auth()->user()->isRoot();
        $roles = $isAdmin ? ['root', 'auxiliar', 'docente', 'user'] : [];
        $carreras = $isAdmin ? Usuario::CARRERAS : [];

        return view('admin.usuarios.create', compact('roles', 'carreras'));
    }

    public function store(StoreUserRequest $request)
    {
        $isAdmin = auth()->user()->isRoot();

        $data = $request->only(['nombre', 'telefono', 'semestre', 'jornada']);
        $data['correo'] = $isAdmin ? $request->correo : 'sin_correo_' . uniqid() . '@temp.local';
        $data['rol'] = $isAdmin ? $request->rol : 'user';
        $data['carrera'] = $isAdmin ? $request->carrera : null;

        if ($request->filled('new_password')) {
            $data['new_password'] = $request->new_password;
        }

        $usuario = $this->userService->crear($data);

        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuario {$usuario->nombre} creado exitosamente.");
    }

    public function edit(Usuario $usuario)
    {
        $isAdmin = auth()->user()->isRoot();

        if (!$isAdmin && in_array($usuario->rol, ['root', 'auxiliar'])) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No tienes permiso para editar este usuario.');
        }

        $roles = $isAdmin ? ['root', 'auxiliar', 'docente', 'user'] : [];
        $carreras = $isAdmin ? Usuario::CARRERAS : [];

        return view('admin.usuarios.edit', compact('usuario', 'roles', 'carreras'));
    }

    public function update(UpdateUserRequest $request, Usuario $usuario)
    {
        $isAdmin = auth()->user()->isRoot();

        if (!$isAdmin && in_array($usuario->rol, ['root', 'auxiliar'])) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No tienes permiso para editar este usuario.');
        }

        $data = $request->only(['nombre', 'telefono', 'semestre', 'jornada']);

        if ($isAdmin) {
            $data['correo'] = $request->correo;
            $data['rol'] = $request->rol;
            $data['carrera'] = $request->carrera;
        }

        if ($request->filled('new_password')) {
            $data['new_password'] = $request->new_password;
        }

        $this->userService->actualizar($usuario, $data);

        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuario {$usuario->nombre} actualizado.");
    }

    public function toggleActive(Usuario $usuario)
    {
        $isAdmin = auth()->user()->isRoot();

        if (!$isAdmin && in_array($usuario->rol, ['root', 'auxiliar'])) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes modificar el estado de este usuario.');
        }

        $usuario->activo = !$usuario->activo;
        $usuario->save();

        $estado = $usuario->activo ? 'activado' : 'desactivado';
        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuario {$usuario->nombre} {$estado}.");
    }

    public function destroy(Usuario $usuario)
    {
        if ($usuario->isRoot()) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No se puede eliminar al super admin.');
        }

        $usuario->delete();

        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuario {$usuario->nombre} eliminado.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::all();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
        
    }

   public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'correo' => 'required|string|email|max:255|unique:usuarios,correo',
        'telefono' => 'required|string|max:15',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $usuario = new Usuario();
    $usuario->nombre = $request->nombre;
    $usuario->correo = $request->correo;
    $usuario->telefono = $request->telefono;
    $usuario->clave = Hash::make($request->password);
    $usuario->puntos_acumulados = 0;
    $usuario->rol = 'usuario'; // Puedes cambiarlo si necesitas
    $usuario->fecha_registro = now();
    $usuario->estado = 1;
    $usuario->save();

    return redirect()->route('login')->with('success', '¡Registro exitoso! Ahora puedes iniciar sesión.');
}

    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios,email,' . $id,
            //'telefono' => 'required|string|max:15',
           // 'password' => 'nullable|string|min:8|confirmed',
        ]);

         $usuario->nombre = $request->nombre;
        $usuario->correo = $request->correo;
        //$usuario->telefono = $request->telefono;

// Si se proporciona una nueva contraseña, actualizarla

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8|confirmed'
            ]);
            $usuario->clave = Hash::make($request->password);
        }

        $usuario->save();

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
    }

    public function perfil()
    {
        $usuario = Auth::user(); // Usuario actualmente autenticado
        return view('usuarios.perfil', compact('usuario'));
    }

    
}
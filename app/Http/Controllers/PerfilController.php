<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

class PerfilController extends Controller
{
    public function index()
    {
        // Obtener el usuario autenticado
        $usuario = Auth::user();

        // Opcional: obtener puntos actualizados desde la base
        $usuario = Usuario::find($usuario->id_usuario);
        return view('usuarios.perfil', compact('usuario'));

    }
}


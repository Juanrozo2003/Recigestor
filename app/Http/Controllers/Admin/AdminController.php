<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;

class AdminController extends Controller
{
    public function historial(Request $request)
    {
        $query = RegistroReciclaje::with(['usuario', 'tipoResiduo', 'contenedor'])
            ->orderBy('fecha', 'desc');

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        $registros = $query->paginate(20);
        $usuarios = Usuario::where('rol', 'user')->orderBy('nombre')->get();

        return view('admin.historial', compact('registros', 'usuarios'));
    }
}

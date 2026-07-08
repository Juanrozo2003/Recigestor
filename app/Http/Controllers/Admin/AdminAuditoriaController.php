<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\AuditoriaPuntos;
use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminAuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where('event', 'LIKE', "%{$buscar}%");
        }

        if ($request->filled('usuario_id')) {
            $query->where('user_id', $request->usuario_id);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(30);
        $usuarios = Usuario::orderBy('nombre')->get();
        $ajustes = AuditoriaPuntos::with(['usuario', 'admin'])
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('admin.auditoria.index', compact('logs', 'usuarios', 'ajustes'));
    }
}

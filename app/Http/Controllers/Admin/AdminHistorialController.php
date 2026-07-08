<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistroReciclaje;
use App\Models\TipoResiduo;
use App\Models\Contenedor;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AdminHistorialController extends Controller
{
    public function index(Request $request)
    {
        $query = RegistroReciclaje::with(['usuario', 'tipoResiduo', 'contenedor']);

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('tipo_residuo')) {
            $query->where('residuo_id', $request->tipo_residuo);
        }

        if ($request->filled('contenedor')) {
            $query->where('contenedor_id', $request->contenedor);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        if ($request->filled('carrera')) {
            $buscar = $request->carrera;
            $query->whereHas('usuario', function ($q) use ($buscar) {
                $q->where('carrera', $buscar);
            });
        }

        if ($request->filled('jornada')) {
            $query->whereHas('usuario', function ($q) use ($request) {
                $q->where('jornada', $request->jornada);
            });
        }

        $registros = $query->orderBy('fecha', 'desc')->paginate(20);
        $tiposResiduo = TipoResiduo::orderBy('nombre')->get();
        $contenedores = Contenedor::orderBy('descripcion')->get();
        $usuarios = Usuario::orderBy('nombre')->get();

        return view('admin.historial', compact('registros', 'tiposResiduo', 'contenedores', 'usuarios'));
    }

    public function exportar(Request $request)
    {
        $query = RegistroReciclaje::with(['usuario', 'tipoResiduo', 'contenedor']);

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('tipo_residuo')) {
            $query->where('residuo_id', $request->tipo_residuo);
        }

        if ($request->filled('contenedor')) {
            $query->where('contenedor_id', $request->contenedor);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        if ($request->filled('carrera')) {
            $buscar = $request->carrera;
            $query->whereHas('usuario', function ($q) use ($buscar) {
                $q->where('carrera', $buscar);
            });
        }

        if ($request->filled('jornada')) {
            $query->whereHas('usuario', function ($q) use ($request) {
                $q->where('jornada', $request->jornada);
            });
        }

        $registros = $query->orderBy('fecha', 'desc')->get();

        $csv = "Fecha,Usuario,Correo,Tipo Residuo,Contenedor,Confianza,Puntos Ganados\n";

        foreach ($registros as $r) {
            $csv .= implode(',', [
                $r->fecha->format('Y-m-d H:i:s'),
                '"' . ($r->usuario->nombre ?? 'N/A') . '"',
                $r->usuario->correo ?? 'N/A',
                '"' . ($r->tipoResiduo->nombre ?? 'N/A') . '"',
                '"' . ($r->contenedor->descripcion ?? 'N/A') . '"',
                $r->confidence_score ?? 'N/A',
                $r->puntos_obtenidos ?? 0,
            ]) . "\n";
        }

        $filename = 'historial_reciclaje_' . now()->format('Y-m-d_His') . '.csv';

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}

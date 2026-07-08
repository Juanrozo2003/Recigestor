<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistorialPuntos;
use App\Models\Usuario;
use App\Services\PointService;
use App\Services\SettingsService;
use App\Http\Requests\Admin\AdjustPointsRequest;
use Illuminate\Http\Request;

class AdminPuntosController extends Controller
{
    public function __construct(
        private PointService $pointService,
        private SettingsService $settings
    ) {}

    public function index(Request $request)
    {
        $query = HistorialPuntos::with('usuario');

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        $historial = $query->orderBy('fecha', 'desc')->paginate(20);
        $usuarios = Usuario::orderBy('nombre')->paginate(20);

        return view('admin.puntos.index', compact('historial', 'usuarios'));
    }

    public function ajustar(AdjustPointsRequest $request)
    {
        $usuario = Usuario::findOrFail($request->usuario_id);

        $this->pointService->ajustarManual(
            $usuario,
            $request->puntos,
            $request->motivo,
            $request->tipo ?? 'ajuste'
        );

        return redirect()->route('admin.puntos.index')
            ->with('success', "Puntos ajustados para {$usuario->nombre}.");
    }

    public function configuracion()
    {
        $configs = [
            'depositos_por_ciclo' => $this->settings->get('depositos_por_ciclo', 5),
            'puntos_por_ciclo' => $this->settings->get('puntos_por_ciclo', 1),
        ];

        return view('admin.puntos.configuracion', compact('configs'));
    }

    public function updateConfig(Request $request)
    {
        $request->validate([
            'depositos_por_ciclo' => 'required|integer|min:1|max:100',
            'puntos_por_ciclo' => 'required|integer|min:1|max:50',
        ]);

        $this->settings->update([
            'depositos_por_ciclo' => $request->depositos_por_ciclo,
            'puntos_por_ciclo' => $request->puntos_por_ciclo,
        ]);

        return redirect()->route('admin.puntos.configuracion')
            ->with('success', 'Reglas de puntos actualizadas.');
    }
}

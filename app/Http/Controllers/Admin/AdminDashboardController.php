<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;
use App\Models\Contenedor;
use App\Models\TipoResiduo;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $mensajeBienvenida = 'Bienvenido, ' . $user->nombre;

        $totalUsuarios = Usuario::where('activo', true)->count();
        $totalReciclajes = RegistroReciclaje::count();
        $totalPuntos = Usuario::sum('puntos_bienestar');

        $depositosConPuntos = RegistroReciclaje::where('puntos_obtenidos', '>', 0)->count();
        $tasaClasificacion = $totalReciclajes > 0
            ? round(($depositosConPuntos / $totalReciclajes) * 100)
            : 0;

        $ultimosReciclajes = RegistroReciclaje::with(['usuario', 'tipoResiduo', 'contenedor'])
            ->orderBy('fecha', 'desc')
            ->take(10)
            ->get();

        $tendenciaMeses = [];
        $tendenciaValores = [];
        for ($i = 5; $i >= 0; $i--) {
            $fecha = Carbon::now()->subMonths($i);
            $tendenciaMeses[] = $fecha->format('M Y');
            $count = RegistroReciclaje::whereYear('fecha', $fecha->year)
                ->whereMonth('fecha', $fecha->month)
                ->count();
            $tendenciaValores[] = $count;
        }

        $canecasData = RegistroReciclaje::join('contenedores', 'registros_reciclaje.contenedor_id', '=', 'contenedores.id')
            ->selectRaw('contenedores.color as color, COUNT(*) as total')
            ->groupBy('contenedores.color')
            ->get();

        $canecasNombres = $canecasData->map(fn($c) => ucfirst($c->color))->toArray();
        $canecasValores = $canecasData->pluck('total')->toArray();

        $residuosData = RegistroReciclaje::join('tipos_residuo', 'registros_reciclaje.residuo_id', '=', 'tipos_residuo.id')
            ->selectRaw('tipos_residuo.nombre as tipo, COUNT(*) as total')
            ->groupBy('tipos_residuo.nombre')
            ->get();

        $residuosNombres = $residuosData->pluck('tipo')->toArray();
        $residuosValores = $residuosData->pluck('total')->toArray();

        $topUsuarios = Usuario::where('puntos_bienestar', '>', 0)
            ->orderByDesc('puntos_bienestar')
            ->take(5)
            ->get();

        $usuariosNombres = $topUsuarios->pluck('nombre')->toArray();
        $usuariosPuntos = $topUsuarios->pluck('puntos_bienestar')->toArray();

        return view('admin.dashboard', compact(
            'mensajeBienvenida',
            'totalReciclajes', 'totalPuntos', 'totalUsuarios', 'tasaClasificacion',
            'ultimosReciclajes',
            'tendenciaMeses', 'tendenciaValores',
            'canecasNombres', 'canecasValores',
            'residuosNombres', 'residuosValores',
            'usuariosNombres', 'usuariosPuntos'
        ));
    }
}

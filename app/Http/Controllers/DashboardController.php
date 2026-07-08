<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\RegistroReciclaje;
use App\Models\Contenedor;
use App\Models\TipoResiduo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        if (!$usuario) {
            return redirect()->route('login');
        }

        if ($usuario->isAdmin()) {
            return $this->adminDashboard($usuario);
        }

        return $this->userDashboard($usuario);
    }

    private function userDashboard($usuario)
    {
        $totalReciclajes = RegistroReciclaje::where('usuario_id', $usuario->id)->count();
        $puntosTotales = $usuario->puntos_bienestar ?? 0;
        
        try {
            $ultimosReciclajes = RegistroReciclaje::with(['tipoResiduo', 'contenedor'])
                ->where('usuario_id', $usuario->id)
                ->orderBy('fecha', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $ultimosReciclajes = collect([]);
        }

        $hora = now()->hour;
        $saludo = $hora < 12 ? 'Buenos días' : ($hora < 18 ? 'Buenas tardes' : 'Buenas noches');
        $mensajeBienvenida = "¡{$saludo} {$usuario->nombre}! Bienvenido a Recigestor.";
        
        return view('dashboard.user', compact(
            'usuario',
            'totalReciclajes',
            'puntosTotales',
            'ultimosReciclajes',
            'mensajeBienvenida'
        ));
    }

    private function adminDashboard($usuario)
    {
        $totalReciclajes = RegistroReciclaje::count();
        $totalPuntos = RegistroReciclaje::sum('puntos_obtenidos');
        $totalUsuarios = Usuario::where('rol', 'user')->where('activo', true)->count();
        
        $totalConClase = RegistroReciclaje::count();
        $exitosas = $totalConClase > 0 ? round(($totalConClase / max($totalConClase, 1)) * 100) : 100;
        $tasaClasificacion = $exitosas;

        $ultimosReciclajes = RegistroReciclaje::with(['usuario', 'tipoResiduo', 'contenedor'])
            ->orderBy('fecha', 'desc')
            ->limit(10)
            ->get();

        $hora = now()->hour;
        $saludo = $hora < 12 ? 'Buenos días' : ($hora < 18 ? 'Buenas tardes' : 'Buenas noches');
        $mensajeBienvenida = "¡{$saludo} {$usuario->nombre}! Bienvenido al Panel de Administración.";

        // Datos para gráficos
        $tendencia = RegistroReciclaje::selectRaw('DATE_FORMAT(fecha, "%Y-%m") as mes, COUNT(*) as total')
            ->groupBy('mes')
            ->orderBy('mes', 'asc')
            ->limit(6)
            ->get();
        $tendenciaMeses = $tendencia->pluck('mes')->toArray();
        $tendenciaValores = $tendencia->pluck('total')->toArray();

        $canecas = DB::table('registros_reciclaje')
            ->join('contenedores', 'contenedores.id', '=', 'registros_reciclaje.contenedor_id')
            ->select('contenedores.color', DB::raw('COUNT(*) as total'))
            ->groupBy('contenedores.color')
            ->get();
        $canecasNombres = $canecas->pluck('color')->map(fn($c) => ucfirst($c))->toArray();
        $canecasValores = $canecas->pluck('total')->toArray();

        $residuos = DB::table('registros_reciclaje')
            ->join('tipos_residuo', 'tipos_residuo.id', '=', 'registros_reciclaje.residuo_id')
            ->select('tipos_residuo.nombre', DB::raw('COUNT(*) as total'))
            ->groupBy('tipos_residuo.nombre')
            ->orderByDesc('total')
            ->limit(7)
            ->get();
        $residuosNombres = $residuos->pluck('nombre')->toArray();
        $residuosValores = $residuos->pluck('total')->toArray();

        $topUsuarios = Usuario::where('rol', 'user')
            ->where('activo', true)
            ->orderByDesc('puntos_bienestar')
            ->limit(5)
            ->get();
        $usuariosNombres = $topUsuarios->pluck('nombre')->toArray();
        $usuariosPuntos = $topUsuarios->pluck('puntos_bienestar')->toArray();

        return view('admin.dashboard', compact(
            'usuario', 'totalReciclajes', 'totalPuntos', 'totalUsuarios',
            'tasaClasificacion', 'ultimosReciclajes', 'mensajeBienvenida',
            'tendenciaMeses', 'tendenciaValores',
            'canecasNombres', 'canecasValores',
            'residuosNombres', 'residuosValores',
            'usuariosNombres', 'usuariosPuntos'
        ));
    }
}

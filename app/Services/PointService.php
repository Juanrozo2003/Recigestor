<?php

namespace App\Services;

use App\Models\AuditoriaPuntos;
use App\Models\CicloReciclaje;
use App\Models\HistorialPuntos;
use App\Models\RegistroReciclaje;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PointService
{
    public function __construct(
        private SettingsService $settings,
        private AuditService $audit
    ) {}

    public function depositar(RegistroReciclaje $registro): void
    {
        $usuario = $registro->usuario;
        if (! $usuario) {
            return;
        }

        DB::transaction(function () use ($registro, $usuario) {
            $ciclo = CicloReciclaje::where('usuario_id', $usuario->id)
                ->where('residuo_id', $registro->residuo_id)
                ->whereNull('fecha_fin')
                ->lockForUpdate()
                ->first();

            if (! $ciclo) {
                $ciclo = CicloReciclaje::create([
                    'usuario_id' => $usuario->id,
                    'residuo_id' => $registro->residuo_id,
                    'depositos_acumulados' => 0,
                    'depositos_requeridos' => $this->settings->get('depositos_por_ciclo', 5),
                    'fecha_inicio' => Carbon::now(),
                ]);
            }

            $ciclo->depositos_acumulados++;
            $ciclo->save();

            if ($ciclo->depositos_acumulados >= $ciclo->depositos_requeridos) {
                $puntosAnteriores = $usuario->puntos_bienestar ?? 0;
                $puntosPorCiclo = $this->settings->get('puntos_por_ciclo', 1);
                $usuario->puntos_bienestar = $puntosAnteriores + $puntosPorCiclo;
                $usuario->save();

                HistorialPuntos::create([
                    'usuario_id' => $usuario->id,
                    'puntos' => $puntosPorCiclo,
                    'tipo' => 'ganado',
                    'motivo' => "Ciclo completado: {$ciclo->depositos_acumulados} depósitos de tipo ".$registro->tipoResiduo?->nombre,
                    'puntos_anteriores' => $puntosAnteriores,
                    'puntos_nuevos' => $usuario->puntos_bienestar,
                ]);

                $ciclo->depositos_acumulados = 0;
                $ciclo->fecha_fin = Carbon::now();
                $ciclo->save();
            }
        });
    }

    public function ajustarManual(Usuario $usuario, int $puntos, string $motivo, ?string $tipo = 'ajuste'): HistorialPuntos
    {
        return DB::transaction(function () use ($usuario, $puntos, $motivo, $tipo) {
            $usuario = Usuario::lockForUpdate()->find($usuario->id);

            $puntosAnteriores = $usuario->puntos_bienestar ?? 0;
            $usuario->puntos_bienestar = $puntosAnteriores + $puntos;
            $usuario->save();

            $historial = HistorialPuntos::create([
                'usuario_id' => $usuario->id,
                'puntos' => $puntos,
                'tipo' => $tipo,
                'motivo' => $motivo,
                'admin_usuario_id' => auth()->id(),
                'puntos_anteriores' => $puntosAnteriores,
                'puntos_nuevos' => $usuario->puntos_bienestar,
            ]);

            AuditoriaPuntos::create([
                'usuario_id' => $usuario->id,
                'admin_usuario_id' => auth()->id(),
                'puntos_anteriores' => $puntosAnteriores,
                'puntos_nuevos' => $usuario->puntos_bienestar,
                'puntos_movidos' => $puntos,
                'tipo_movimiento' => $tipo,
                'motivo' => $motivo,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return $historial;
        });
    }
}

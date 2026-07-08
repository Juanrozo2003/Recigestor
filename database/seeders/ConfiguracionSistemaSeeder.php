<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionSistemaSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            ['clave' => 'depositos_por_ciclo', 'valor' => 5, 'tipo' => 'integer', 'descripcion' => 'Número de depósitos para completar un ciclo'],
            ['clave' => 'puntos_por_ciclo', 'valor' => 1, 'tipo' => 'integer', 'descripcion' => 'Puntos otorgados por cada ciclo completado'],
            ['clave' => 'min_confidence_threshold', 'valor' => 0.5, 'tipo' => 'float', 'descripcion' => 'Umbral mínimo de confianza para aceptar clasificación'],
            ['clave' => 'operational_hours_start', 'valor' => '06:00', 'tipo' => 'string', 'descripcion' => 'Hora de inicio de operación'],
            ['clave' => 'operational_hours_end', 'valor' => '18:00', 'tipo' => 'string', 'descripcion' => 'Hora de fin de operación'],
            ['clave' => 'max_daily_deposits', 'valor' => 20, 'tipo' => 'integer', 'descripcion' => 'Máximo de depósitos diarios por usuario'],
            ['clave' => 'roboflow_api_url', 'valor' => 'https://detect.roboflow.com/infer/workflows/recigestordetectoryolo11/clasificador-de-basura-para-laravel-1782338383962', 'tipo' => 'string', 'descripcion' => 'URL del API de Roboflow'],
            ['clave' => 'system_name', 'valor' => 'Recigestor AUNAR', 'tipo' => 'string', 'descripcion' => 'Nombre del sistema'],
        ];

        foreach ($configs as $config) {
            $config['valor'] = json_encode($config['valor']);
            $config['updated_at'] = now();
            DB::table('configuracion_sistema')->updateOrInsert(
                ['clave' => $config['clave']],
                $config
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoResiduo;

class TipoResiduoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'Orgánico',        'clase_yolo' => '01_organico'],
            ['nombre' => 'Papel/Cartón',    'clase_yolo' => '02_papel_carton'],
            ['nombre' => 'Plástico',        'clase_yolo' => '03_plastico_pet'],
            ['nombre' => 'Vidrio',          'clase_yolo' => '04_vidrio'],
            ['nombre' => 'Metal',           'clase_yolo' => '05_metales'],
            ['nombre' => 'Peligroso',       'clase_yolo' => '06_peligroso'],
            ['nombre' => 'Electrónico',     'clase_yolo' => '07_electronico'],
            ['nombre' => 'No aprovechable', 'clase_yolo' => '08_no_reciclable'],
        ];

        foreach ($tipos as $tipo) {
            TipoResiduo::updateOrCreate(
                ['clase_yolo' => $tipo['clase_yolo']],
                ['nombre' => $tipo['nombre']]
            );
        }
    }
}

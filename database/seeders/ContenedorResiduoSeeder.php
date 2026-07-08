<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contenedor;
use App\Models\TipoResiduo;

class ContenedorResiduoSeeder extends Seeder
{
    public function run(): void
    {
        $blanco = Contenedor::where('color', 'blanco')->first();
        $verde  = Contenedor::where('color', 'verde')->first();
        $negro  = Contenedor::where('color', 'negro')->first();

        $organico      = TipoResiduo::where('clase_yolo', '01_organico')->first();
        $papel         = TipoResiduo::where('clase_yolo', '02_papel_carton')->first();
        $plastico      = TipoResiduo::where('clase_yolo', '03_plastico_pet')->first();
        $vidrio        = TipoResiduo::where('clase_yolo', '04_vidrio')->first();
        $metal         = TipoResiduo::where('clase_yolo', '05_metales')->first();
        $noAprovechable = TipoResiduo::where('clase_yolo', '08_no_reciclable')->first();

        if ($blanco) {
            $blanco->residuos()->syncWithoutDetaching([
                $papel->id       ?? 0,
                $plastico->id    ?? 0,
                $vidrio->id      ?? 0,
                $metal->id       ?? 0,
            ]);
        }

        if ($verde) {
            $verde->residuos()->syncWithoutDetaching([
                $organico->id    ?? 0,
            ]);
        }

        if ($negro) {
            $negro->residuos()->syncWithoutDetaching([
                $noAprovechable->id ?? 0,
            ]);
        }
    }
}

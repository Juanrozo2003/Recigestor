<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contenedor;

class ContenedorSeeder extends Seeder
{
    public function run(): void
    {
        $contenedores = [
            ['color' => 'blanco', 'descripcion' => 'Reciclables limpios y secos',       'puntos_base' => 10],
            ['color' => 'verde',  'descripcion' => 'Orgánicos aprovechables',            'puntos_base' => 15],
            ['color' => 'negro',  'descripcion' => 'No aprovechables',                   'puntos_base' => 5],
            ['color' => 'rojo',   'descripcion' => 'Peligrosos y electrónicos',          'puntos_base' => 5],
        ];

        foreach ($contenedores as $contenedor) {
            Contenedor::updateOrCreate(
                ['color' => $contenedor['color']],
                ['descripcion' => $contenedor['descripcion'], 'puntos_base' => $contenedor['puntos_base']]
            );
        }
    }
}

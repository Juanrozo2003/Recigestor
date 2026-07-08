<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::updateOrCreate(
            ['correo' => 'admin@campusvirtual.aunarvillavicencio.edu.co'],
            [
                'nombre' => 'Admin',
                'clave' => Hash::make('Admin123'),
                'rol' => 'root',
                'activo' => true,
                'puntos_bienestar' => 0,
                'fecha_registro' => now(),
            ]
        );

        Usuario::updateOrCreate(
            ['correo' => 'auxiliar@campusvirtual.aunarvillavicencio.edu.co'],
            [
                'nombre' => 'Auxiliar',
                'clave' => Hash::make('Auxiliar123'),
                'rol' => 'auxiliar',
                'activo' => true,
                'puntos_bienestar' => 0,
                'fecha_registro' => now(),
            ]
        );

        Usuario::updateOrCreate(
            ['correo' => 'juan@campusvirtual.aunarvillavicencio.edu.co'],
            [
                'nombre' => 'Juan',
                'clave' => Hash::make('Juan123'),
                'rol' => 'user',
                'activo' => true,
                'puntos_bienestar' => 0,
                'fecha_registro' => now(),
            ]
        );
    }
}

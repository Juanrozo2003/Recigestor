<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("ALTER TABLE contenedores MODIFY COLUMN color ENUM('blanco','verde','negro','rojo') NOT NULL");

        DB::table('contenedores')->insert([
            'color' => 'rojo',
            'descripcion' => 'Peligrosos y electrónicos',
            'puntos_base' => 5,
        ]);
    }

    public function down(): void
    {
        DB::table('contenedores')->where('color', 'rojo')->delete();

        DB::unprepared("ALTER TABLE contenedores MODIFY COLUMN color ENUM('blanco','verde','negro') NOT NULL");
    }
};

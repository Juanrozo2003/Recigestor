<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $configs = DB::table('configuracion_sistema')->get();
        foreach ($configs as $config) {
            $jsonValue = json_encode($config->valor);
            DB::table('configuracion_sistema')
                ->where('id', $config->id)
                ->update(['valor' => $jsonValue]);
        }

        DB::statement("ALTER TABLE configuracion_sistema MODIFY COLUMN valor JSON NOT NULL");

        Schema::table('configuracion_sistema', function ($table) {
            $table->string('tipo', 20)->default('general')->after('valor');
        });

        DB::table('configuracion_sistema')->whereIn('clave', [
            'umbral_confianza_minimo', 'mensaje_peligroso', 'mensaje_electronico', 'mensaje_no_aprovechable'
        ])->update(['tipo' => 'ia']);

        DB::table('configuracion_sistema')->whereIn('clave', [
            'depositos_por_ciclo', 'puntos_por_ciclo'
        ])->update(['tipo' => 'puntos']);

        DB::table('configuracion_sistema')->whereIn('clave', [
            'limite_intentos_login', 'tiempo_bloqueo_minutos'
        ])->update(['tipo' => 'seguridad']);
    }

    public function down(): void
    {
        Schema::table('configuracion_sistema', function ($table) {
            $table->dropColumn('tipo');
        });
        DB::statement("ALTER TABLE configuracion_sistema MODIFY COLUMN valor TEXT NOT NULL");
    }
};

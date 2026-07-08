<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historial_puntos', function ($table) {
            $table->foreignId('admin_usuario_id')->nullable()
                  ->after('usuario_id')
                  ->constrained('usuarios', 'id')
                  ->onDelete('set null');
            $table->integer('puntos_anteriores')->default(0)->after('puntos');
            $table->integer('puntos_nuevos')->default(0)->after('puntos_anteriores');
            $table->text('motivo')->nullable()->after('puntos_nuevos');
        });
    }

    public function down(): void
    {
        Schema::table('historial_puntos', function ($table) {
            $table->dropForeign(['admin_usuario_id']);
            $table->dropColumn(['admin_usuario_id', 'puntos_anteriores', 'puntos_nuevos', 'motivo']);
        });
    }
};

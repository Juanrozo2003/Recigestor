<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registros_reciclaje', function ($table) {
            $table->index(['fecha', 'usuario_id', 'residuo_id'], 'registros_fecha_usuario_residuo_idx');
            $table->index(['fecha', 'usuario_id'], 'registros_fecha_usuario_idx');
            $table->index(['residuo_id', 'contenedor_id'], 'registros_residuo_contenedor_idx');

            $table->decimal('confidence_score', 5, 4)->nullable()->after('observaciones');
            $table->index('confidence_score', 'registros_confidence_idx');
        });
    }

    public function down(): void
    {
        Schema::table('registros_reciclaje', function ($table) {
            $table->dropIndex('registros_fecha_usuario_residuo_idx');
            $table->dropIndex('registros_fecha_usuario_idx');
            $table->dropIndex('registros_residuo_contenedor_idx');
            $table->dropIndex('registros_confidence_idx');
            $table->dropColumn('confidence_score');
        });
    }
};

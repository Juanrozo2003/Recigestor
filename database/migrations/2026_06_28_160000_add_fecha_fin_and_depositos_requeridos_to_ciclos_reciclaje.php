<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ciclos_reciclaje', function (Blueprint $table) {
            $table->timestamp('fecha_fin')->nullable()->after('fecha_inicio');
            $table->integer('depositos_requeridos')->default(5)->after('depositos_acumulados');
        });
    }

    public function down(): void
    {
        Schema::table('ciclos_reciclaje', function (Blueprint $table) {
            $table->dropColumn(['fecha_fin', 'depositos_requeridos']);
        });
    }
};

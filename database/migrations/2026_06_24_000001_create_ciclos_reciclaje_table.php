<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ciclos_reciclaje', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('residuo_id')->constrained('tipos_residuo');
            $table->integer('depositos_acumulados')->default(0);
            $table->timestamp('fecha_inicio')->useCurrent();
            $table->timestamps();
            $table->unique(['usuario_id', 'residuo_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ciclos_reciclaje');
    }
};

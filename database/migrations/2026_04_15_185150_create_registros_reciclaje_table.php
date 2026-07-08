<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('registros_reciclaje', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('contenedor_id')->constrained('contenedores');
            $table->foreignId('residuo_id')->constrained('tipos_residuo');
            $table->integer('cantidad');
            $table->float('peso_estimado');
            $table->integer('puntos_obtenidos');
            $table->timestamp('fecha')->useCurrent();
            $table->text('observaciones')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('registros_reciclaje');
    }
};
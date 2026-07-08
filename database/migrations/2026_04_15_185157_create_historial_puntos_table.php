<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('historial_puntos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('registro_id')->nullable()->constrained('registros_reciclaje')->onDelete('set null');
            $table->integer('puntos');
            $table->enum('tipo', ['ganancia', 'canje']);
            $table->string('descripcion', 255)->nullable();
            $table->timestamp('fecha')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('historial_puntos');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('auditoria_puntos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('admin_usuario_id')->nullable()->constrained('usuarios')->onDelete('set null');
            $table->enum('tipo', ['reciclaje', 'ajuste_manual', 'correccion', 'registro_inicial']);
            $table->integer('puntos_anteriores')->default(0);
            $table->integer('puntos_modificados')->default(0);
            $table->integer('puntos_nuevos')->default(0);
            $table->text('motivo')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('auditoria_puntos');
    }
};

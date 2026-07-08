<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('correo', 100)->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('clave', 255);
            $table->integer('puntos_bienestar')->default(0);
            $table->string('semestre', 20)->nullable();
            $table->string('carrera', 100)->nullable();
            $table->enum('jornada', ['diurna', 'nocturna', 'sabatina'])->nullable();
            $table->enum('rol', ['user', 'admin'])->default('user');
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamp('ultimo_login')->nullable();
            $table->integer('intentos_fallidos')->default(0);
            $table->timestamp('bloqueado_hasta')->nullable();
            $table->rememberToken();
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuarios');
    }
};
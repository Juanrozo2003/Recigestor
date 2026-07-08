<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contenedores', function (Blueprint $table) {
            $table->id();
            $table->enum('color', ['blanco', 'verde', 'negro']);
            $table->string('descripcion', 100);
            $table->integer('puntos_base')->comment('Puntos base por unidad');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contenedores');
    }
};
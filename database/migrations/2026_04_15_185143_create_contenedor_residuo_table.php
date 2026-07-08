<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contenedor_residuo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contenedor_id')->constrained('contenedores');
            $table->foreignId('residuo_id')->constrained('tipos_residuo');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contenedor_residuo');
    }
};
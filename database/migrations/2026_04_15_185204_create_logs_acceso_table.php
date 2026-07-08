<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('logs_acceso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->onDelete('set null');
            $table->string('accion', 255);
            $table->string('ip', 45)->nullable();
            $table->timestamp('fecha')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('logs_acceso');
    }
};
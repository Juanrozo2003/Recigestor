<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tipos_residuo', function (Blueprint $table) {
            $table->string('clase_yolo', 50)->nullable()->after('peso_promedio')
                ->comment('Nombre de la clase en el modelo YOLO');
        });
    }

    public function down()
    {
        Schema::table('tipos_residuo', function (Blueprint $table) {
            $table->dropColumn('clase_yolo');
        });
    }
};

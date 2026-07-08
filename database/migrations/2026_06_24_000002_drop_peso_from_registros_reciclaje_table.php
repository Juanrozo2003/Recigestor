<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('registros_reciclaje', function (Blueprint $table) {
            $table->dropColumn('peso_estimado');
        });
    }

    public function down()
    {
        Schema::table('registros_reciclaje', function (Blueprint $table) {
            $table->float('peso_estimado')->after('cantidad');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE usuarios MODIFY COLUMN rol ENUM('user','docente','admin','root','auxiliar') NOT NULL DEFAULT 'user'");

        Schema::table('usuarios', function ($table) {
            $table->index(['activo', 'rol'], 'usuarios_activo_rol_index');
        });

        DB::table('usuarios')->where('rol', 'admin')->update(['rol' => 'root']);
    }

    public function down(): void
    {
        DB::table('usuarios')->where('rol', 'root')->update(['rol' => 'admin']);

        Schema::table('usuarios', function ($table) {
            $table->dropIndex('usuarios_activo_rol_index');
        });

        DB::statement("ALTER TABLE usuarios MODIFY COLUMN rol ENUM('user','admin') NOT NULL DEFAULT 'user'");
    }
};

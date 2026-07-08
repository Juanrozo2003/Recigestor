<?php
// app/Models/LogAcceso.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAcceso extends Model
{
    protected $table = 'logs_acceso';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'accion',
        'ip',
        'fecha'
    ];

    protected $casts = [
        'fecha' => 'datetime'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public static function registrar($usuarioId, $accion)
    {
        return self::create([
            'usuario_id' => $usuarioId,
            'accion' => $accion,
            'ip' => request()->ip(),
            'fecha' => now()
        ]);
    }
}
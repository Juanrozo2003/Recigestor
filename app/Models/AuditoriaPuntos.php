<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaPuntos extends Model
{
    protected $table = 'auditoria_puntos';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'usuario_id',
        'admin_usuario_id',
        'tipo',
        'puntos_anteriores',
        'puntos_modificados',
        'puntos_nuevos',
        'motivo',
    ];

    protected $casts = [
        'puntos_anteriores' => 'integer',
        'puntos_modificados' => 'integer',
        'puntos_nuevos' => 'integer',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function admin()
    {
        return $this->belongsTo(Usuario::class, 'admin_usuario_id');
    }
}

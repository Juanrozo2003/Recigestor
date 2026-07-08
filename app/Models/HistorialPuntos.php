<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialPuntos extends Model
{
    protected $table = 'historial_puntos';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id', 'registro_id', 'admin_usuario_id',
        'puntos', 'tipo', 'descripcion', 'fecha',
        'puntos_anteriores', 'puntos_nuevos', 'motivo',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'puntos' => 'integer',
        'puntos_anteriores' => 'integer',
        'puntos_nuevos' => 'integer',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function registro()
    {
        return $this->belongsTo(RegistroReciclaje::class, 'registro_id');
    }

    public function admin()
    {
        return $this->belongsTo(Usuario::class, 'admin_usuario_id');
    }

    public function scopeGanancias($query)
    {
        return $query->where('tipo', 'ganancia');
    }

    public function scopeCanjes($query)
    {
        return $query->where('tipo', 'canje');
    }

    public function scopeAjustesManuales($query)
    {
        return $query->where('tipo', 'ajuste_manual');
    }
}

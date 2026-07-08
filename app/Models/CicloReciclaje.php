<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicloReciclaje extends Model
{
    protected $table = 'ciclos_reciclaje';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'usuario_id',
        'residuo_id',
        'depositos_acumulados',
        'depositos_requeridos',
        'fecha_inicio',
        'fecha_fin',
    ];

    protected $casts = [
        'depositos_acumulados' => 'integer',
        'depositos_requeridos' => 'integer',
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function tipoResiduo()
    {
        return $this->belongsTo(TipoResiduo::class, 'residuo_id');
    }
}

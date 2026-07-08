<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoResiduo extends Model
{
    use HasFactory;

    protected $table = 'tipos_residuo';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'clase_yolo'
    ];

    public function contenedores()
    {
        return $this->belongsToMany(Contenedor::class, 'contenedor_residuo', 'residuo_id', 'contenedor_id');
    }

    public function registrosReciclaje()
    {
        return $this->hasMany(RegistroReciclaje::class, 'residuo_id');
    }
}
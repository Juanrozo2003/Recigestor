<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contenedor extends Model
{
    use HasFactory;

    protected $table = 'contenedores';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'color',
        'descripcion',
        'puntos_base',
    ];

    public function residuos()
    {
        return $this->belongsToMany(TipoResiduo::class, 'contenedor_residuo', 'contenedor_id', 'residuo_id');
    }

    public function tiposResiduo()
    {
        return $this->residuos();
    }

    public function registrosReciclaje()
    {
        return $this->hasMany(RegistroReciclaje::class, 'contenedor_id');
    }

    public function getColorNombreAttribute()
    {
        return [
            'blanco' => 'Blanco',
            'verde' => 'Verde',
            'negro' => 'Negro',
            'rojo' => 'Rojo',
        ][$this->color] ?? $this->color;
    }

    public function getColorClassAttribute()
    {
        return [
            'blanco' => 'bg-white border',
            'verde' => 'bg-success',
            'negro' => 'bg-dark',
            'rojo' => 'bg-danger',
        ][$this->color] ?? 'bg-secondary';
    }
}

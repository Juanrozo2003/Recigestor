<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Residuo extends Model
{
    use HasFactory;

    protected $table = 'residuos';

    protected $fillable = [
        'nombre',
        'tipo',
        'cantidad',
        'ubicacion',
        'fecha_registro',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
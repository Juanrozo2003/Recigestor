<?php
// app/Models/Clasificacion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clasificacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'resultados',
        'imagen_path'
    ];

    protected $casts = [
        'resultados' => 'array'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
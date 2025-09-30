<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';
      protected $primaryKey = 'id_usuario'; // Clave primaria personalizada
    public $timestamps = false; // No usar created_at ni updated_at

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'clave',
        'puntos_acumulados',
        'rol',
        'fecha_registro',
        'estado', //
    ];

    protected $hidden = [
        'clave',
        'remember_token',
    ];

    /**
     * Laravel espera el campo de contraseña como 'password'.
     * Aquí le decimos que use 'clave'.
     */    // Usamos 'clave' como contraseña

    public function getAuthPassword()
    {
        return $this->clave;
    }

    /**
     * Laravel usa 'email' por defecto para autenticación.
     * Aquí le indicamos que debe usar 'correo'.
     */
    public function getAuthIdentifierName()
    {
        return 'correo';
    }

    /**
     * Por si usas casting en el futuro (opcional).
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}

<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    // Carreras oficiales AUNAR Villavicencio
    public const CARRERAS = [
        'Administración de Empresas',
        'Contaduría Pública',
        'Ingeniería Informática',
        'Diseño Visual',
        'Seguridad y Salud en el Trabajo',
        'Tecnología en Decoración de Interiores',
        'Tecnología en Gestión de la Seguridad y Salud en el Trabajo',
    ];

    public const SEMESTRES = [1, 2, 3, 4, 5, 6, 7, 8, 9];

    public const JORNADAS = ['Diurna', 'Nocturna', 'Sabatina'];

    public const JORNADA_MAP = [
        'diurna' => 'Diurna',
        'nocturna' => 'Nocturna',
        'sabatina' => 'Sabatina',
    ];

    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'correo', 'telefono', 'clave', 'semestre', 'carrera',
        'jornada', 'rol', 'activo', 'puntos_bienestar', 'fecha_registro',
        'ultimo_login', 'intentos_fallidos', 'bloqueado_hasta', 'remember_token'
    ];

    protected $hidden = ['clave', 'remember_token'];

    protected $casts = [
        'activo' => 'boolean',
        'bloqueado_hasta' => 'datetime',
        'fecha_registro' => 'datetime',
        'ultimo_login' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->clave;
    }

    public function isRoot(): bool
    {
        return $this->rol === 'root';
    }

    public function isAuxiliary(): bool
    {
        return $this->rol === 'auxiliar';
    }

    public function isAdmin(): bool
    {
        return in_array($this->rol, ['root', 'auxiliar']);
    }

    public function isBlocked(): bool
    {
        if (!$this->bloqueado_hasta) return false;
        return now()->lessThan($this->bloqueado_hasta);
    }

    public function isActive(): bool
    {
        return $this->activo == 1 || $this->activo === true;
    }

    public function registrosReciclaje()
    {
        return $this->hasMany(RegistroReciclaje::class, 'usuario_id');
    }

    public function historialPuntos()
    {
        return $this->hasMany(HistorialPuntos::class, 'usuario_id');
    }

    public function logsAcceso()
    {
        return $this->hasMany(LogAcceso::class, 'usuario_id');
    }

    public function ciclosReciclaje()
    {
        return $this->hasMany(CicloReciclaje::class, 'usuario_id');
    }

    public function auditoriaPuntos()
    {
        return $this->hasMany(AuditoriaPuntos::class, 'usuario_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}

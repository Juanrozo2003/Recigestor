<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroReciclaje extends Model
{
    protected $table = 'registros_reciclaje';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'usuario_id', 'contenedor_id', 'residuo_id', 'cantidad',
        'puntos_obtenidos', 'fecha', 'observaciones', 'confidence_score',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'puntos_obtenidos' => 'integer',
        'confidence_score' => 'float',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function contenedor()
    {
        return $this->belongsTo(Contenedor::class, 'contenedor_id');
    }

    public function tipoResiduo()
    {
        return $this->belongsTo(TipoResiduo::class, 'residuo_id');
    }

    public function historialPuntos()
    {
        return $this->hasOne(HistorialPuntos::class, 'registro_id');
    }

    public function scopeDelMes($query, $mes = null, $año = null)
    {
        $mes = $mes ?? now()->month;
        $año = $año ?? now()->year;
        return $query->whereMonth('fecha', $mes)->whereYear('fecha', $año);
    }

    public function scopeDeUsuario($query, $usuarioId)
    {
        return $query->where('usuario_id', $usuarioId);
    }

    public function scopeFechas($query, ?string $desde, ?string $hasta)
    {
        if ($desde) $query->where('fecha', '>=', $desde);
        if ($hasta) $query->where('fecha', '<=', $hasta . ' 23:59:59');
        return $query;
    }

    public function scopeSemestre($query, ?string $semestre)
    {
        if (!$semestre) return $query;
        return $query->whereHas('usuario', fn($q) => $q->where('semestre', $semestre));
    }

    public function scopeCarrera($query, ?string $carrera)
    {
        if (!$carrera) return $query;
        return $query->whereHas('usuario', fn($q) => $q->where('carrera', $carrera));
    }

    public function scopeJornada($query, ?string $jornada)
    {
        if (!$jornada) return $query;
        return $query->whereHas('usuario', fn($q) => $q->where('jornada', $jornada));
    }

    public function scopeResiduo($query, ?int $residuoId)
    {
        if (!$residuoId) return $query;
        return $query->where('residuo_id', $residuoId);
    }

    public function scopeContenedor($query, ?int $contenedorId)
    {
        if (!$contenedorId) return $query;
        return $query->where('contenedor_id', $contenedorId);
    }

    public function scopeNombreUsuario($query, ?string $nombre)
    {
        if (!$nombre) return $query;
        return $query->whereHas('usuario', fn($q) => $q->where('nombre', 'LIKE', "%{$nombre}%"));
    }

    public function scopeConfianza($query, ?float $min, ?float $max)
    {
        if ($min !== null) $query->where('confidence_score', '>=', $min);
        if ($max !== null) $query->where('confidence_score', '<=', $max);
        return $query;
    }
}

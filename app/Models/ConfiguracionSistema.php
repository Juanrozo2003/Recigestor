<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionSistema extends Model
{
    protected $table = 'configuracion_sistema';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = ['clave', 'valor', 'descripcion', 'tipo'];

    protected $casts = [
        'valor' => 'array',
    ];

    public static function getValue(string $clave, mixed $default = null): mixed
    {
        $config = self::where('clave', $clave)->first();
        return $config?->valor ?? $default;
    }

    public static function getRaw(string $clave, ?string $default = null): ?string
    {
        $config = self::where('clave', $clave)->first();
        if (!$config) return $default;

        $valor = $config->valor;
        return is_string($valor) ? $valor : json_encode($valor);
    }
}

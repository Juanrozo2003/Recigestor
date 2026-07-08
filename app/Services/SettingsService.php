<?php

namespace App\Services;

use App\Models\ConfiguracionSistema;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    private const CACHE_PREFIX = 'config_';
    private const CACHE_TTL = 60 * 24;

    public function getAll(): array
    {
        $configs = ConfiguracionSistema::pluck('valor', 'clave')->toArray();
        return array_map(function ($v) {
            $decoded = json_decode($v, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : $v;
        }, $configs);
    }

    public function get(string $clave, $default = null)
    {
        return Cache::remember(self::CACHE_PREFIX . $clave, self::CACHE_TTL, function () use ($clave, $default) {
            $config = ConfiguracionSistema::where('clave', $clave)->first();
            if (!$config) return $default;
            $decoded = json_decode($config->valor, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : $config->valor;
        });
    }

    public function set(string $clave, $valor, string $tipo = 'string'): void
    {
        ConfiguracionSistema::updateOrCreate(
            ['clave' => $clave],
            ['valor' => json_encode($valor), 'tipo' => $tipo]
        );
        Cache::forget(self::CACHE_PREFIX . $clave);
    }

    public function update(array $configs): void
    {
        foreach ($configs as $clave => $valor) {
            $tipo = is_numeric($valor) ? 'integer' : (is_bool($valor) ? 'boolean' : 'string');
            $this->set($clave, $valor, $tipo);
        }
    }
}

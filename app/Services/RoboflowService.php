<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RoboflowService
{
    protected string $workflowUrl = 'https://detect.roboflow.com/infer/workflows/recigestordetectoryolo11/clasificador-de-basura-para-laravel-1782338383962';

    protected string $apiKey;

    protected array $mapaClases = [
        '01_organico'       => 'organico',
        '02_papel_carton'   => 'carton',
        '03_plastico_pet'   => 'plastico',
        '04_vidrio'         => 'vidrio',
        '05_metales'        => 'metales',
        '06_peligroso'      => 'peligroso',
        '07_electronico'    => 'electronico',
        '08_no_reciclable'  => 'no_aprovechable',
    ];

    protected array $sugerencias = [
        'peligroso' => 'Los residuos peligrosos deben depositarse en un punto de recolección especial. En caso de no tener uno cerca, deposítelo en el contenedor negro.',
        'electronico' => 'Los residuos electrónicos deben depositarse en un punto de recolección especial. En caso de no tener uno cerca, deposítelo en el contenedor negro.',
        'no_aprovechable' => 'Los residuos no reciclables deben depositarse en un punto de recolección especial. En caso de no tener uno cerca, deposítelo en el contenedor negro.',
    ];

    public function __construct()
    {
        $this->apiKey = config('services.roboflow.api_key', env('ROBOFLOW_API_KEY', 'l0RC0sexFS9IZKt65Nh6'));
    }

    public function clasificar(string $imagenBase64): array
    {
        try {
            $base64puro = $this->limpiarBase64($imagenBase64);

            $response = Http::timeout(60)->post($this->workflowUrl, [
                'api_key' => $this->apiKey,
                'inputs' => [
                    'image' => [
                        'type'  => 'base64',
                        'value' => $base64puro,
                    ],
                ],
            ]);

            if (!$response->successful()) {
                Log::error('Roboflow Workflow error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return [
                    'success' => false,
                    'message' => 'Error al consultar el modelo de clasificación.',
                ];
            }

            $data = $response->json();
            Log::info('Roboflow workflow response', ['data' => $data]);

            $outputs = $data['outputs'][0] ?? [];
            if (is_string($outputs)) {
                $outputs = json_decode($outputs, true);
            }

            $predictions = $outputs['predictions'] ?? [];

            if (is_string($predictions)) {
                $predictions = json_decode($predictions, true);
            }

            if (empty($predictions) || !is_array($predictions)) {
                return [
                    'success' => false,
                    'message' => 'El modelo no devolvió predicciones válidas.',
                ];
            }

            // ───── PROCESAMIENTO DE PREDICCIONES MEJORADO ─────
            $prediccionesRaw = [];

            // Formato 1: el workflow de clasificación devuelve 'top' y 'confidence' (objeto único)
            if (isset($predictions['top']) && isset($predictions['confidence'])) {
                $claseOriginal = $predictions['top'];
                $nombreMapeado = $this->mapaClases[$claseOriginal] ?? $claseOriginal;
                $prediccionesRaw[] = [
                    'class'      => $nombreMapeado,
                    'confidence' => (float) $predictions['confidence'],
                ];
            }
            // Formato 2: arreglo de predicciones con 'class' y 'confidence'
            else {
                foreach ($predictions as $pred) {
                    if (is_string($pred)) {
                        $pred = json_decode($pred, true);
                    }
                    if (!is_array($pred)) continue;

                    $claseOriginal = $pred['class'] ?? '';
                    if (empty($claseOriginal)) continue;

                    $nombreMapeado = $this->mapaClases[$claseOriginal] ?? $claseOriginal;
                    $prediccionesRaw[] = [
                        'class'      => $nombreMapeado,
                        'confidence' => (float) ($pred['confidence'] ?? 0),
                    ];
                }
            }

            if (empty($prediccionesRaw)) {
                Log::warning('Formato de predicción no reconocido', ['predictions' => $predictions]);
                return [
                    'success' => false,
                    'message' => 'No se pudo determinar la clase del residuo.',
                ];
            }

            return [
                'success'          => true,
                'predicciones_raw' => $prediccionesRaw,
            ];

        } catch (\Exception $e) {
            Log::error('Excepción en RoboflowService: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error interno al clasificar: ' . $e->getMessage(),
            ];
        }
    }

    public function fusionarPredicciones(array $prediccionesRaw): array
    {
        if (empty($prediccionesRaw)) {
            return ['nombre' => null, 'confianza' => 0];
        }

        usort($prediccionesRaw, function ($a, $b) {
            return $b['confidence'] <=> $a['confidence'];
        });

        $mejor = $prediccionesRaw[0];

        return [
            'nombre'    => $mejor['class'],
            'confianza' => round($mejor['confidence'], 4),
        ];
    }

    public function getSugerencia(?string $claseMapeada): ?string
    {
        if ($claseMapeada === null) {
            return null;
        }
        return $this->sugerencias[$claseMapeada] ?? null;
    }

    private function limpiarBase64(string $dataUrl): string
    {
        if (str_contains($dataUrl, ',')) {
            return substr($dataUrl, strpos($dataUrl, ',') + 1);
        }
        return $dataUrl;
    }
}
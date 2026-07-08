<?php

namespace App\Http\Controllers;

use App\Models\CicloReciclaje;
use App\Models\Contenedor;
use App\Models\RegistroReciclaje;
use App\Models\TipoResiduo;
use App\Models\Usuario;
use App\Services\AuditService;
use App\Services\PointService;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ClasificacionController extends Controller
{
    private $apiKey;

    private $apiUrl;

    private $mappings = [
        '01_organico' => '01_organico',
        '02_papel_carton' => '02_papel_carton',
        '03_plastico_pet' => '03_plastico_pet',
        '04_vidrio' => '04_vidrio',
        '05_metales' => '05_metales',
        '06_peligroso' => '06_peligroso',
        '07_electronico' => '07_electronico',
        '08_no_reciclable' => '08_no_reciclable',
    ];

    private $binMappings = [
        '01_organico' => 'verde',
        '02_papel_carton' => 'blanco',
        '03_plastico_pet' => 'blanco',
        '04_vidrio' => 'blanco',
        '05_metales' => 'blanco',
        '06_peligroso' => null,
        '07_electronico' => null,
        '08_no_reciclable' => 'negro',
    ];

    private $classNames = [
        '01_organico' => 'Orgánico',
        '02_papel_carton' => 'Papel/Cartón',
        '03_plastico_pet' => 'Plástico',
        '04_vidrio' => 'Vidrio',
        '05_metales' => 'Metal',
        '06_peligroso' => 'Peligroso',
        '07_electronico' => 'Electrónico',
        '08_no_reciclable' => 'No Aprovechable',
    ];

    public function __construct(
        private PointService $pointService,
        private SettingsService $settings,
        private AuditService $audit
    ) {
        $this->apiKey = config('services.roboflow.api_key');
        $this->apiUrl = config('services.roboflow.api_url');
    }

    public function index()
    {
        return view('clasificacion.index');
    }

    public function historial()
    {
        $usuario = auth()->user();
        $userId = $usuario->id;

        $registros = RegistroReciclaje::where('usuario_id', $userId)
            ->with(['tipoResiduo', 'contenedor'])
            ->orderBy('fecha', 'desc')
            ->paginate(15);

        $totalReciclajes = RegistroReciclaje::where('usuario_id', $userId)->count();
        $totalPuntos = $usuario->puntos_bienestar ?? 0;
        $totalPuntosGanados = RegistroReciclaje::where('usuario_id', $userId)->sum('puntos_obtenidos');
        $diasActivo = max(1, (int) RegistroReciclaje::where('usuario_id', $userId)
            ->selectRaw('COUNT(DISTINCT DATE(fecha)) as dias')->value('dias'));
        $promedioDiario = $totalPuntos / $diasActivo;

        $porTipo = RegistroReciclaje::where('usuario_id', $userId)
            ->join('tipos_residuo', 'registros_reciclaje.residuo_id', '=', 'tipos_residuo.id')
            ->select('tipos_residuo.nombre', DB::raw('COUNT(*) as total'))
            ->groupBy('tipos_residuo.nombre')
            ->get();

        $estadisticas = [
            'total_reciclajes' => $totalReciclajes,
            'total_puntos_ganados' => $totalPuntosGanados,
            'total_depositos' => $totalReciclajes,
            'promedio_diario' => round($promedioDiario, 2),
            'por_tipo_residuo' => $porTipo,
        ];

        return view('clasificacion.historial', compact('registros', 'estadisticas'));
    }

    public function estadisticas()
    {
        $usuario = auth()->user();
        $userId = $usuario->id;

        $totalReciclajes = RegistroReciclaje::where('usuario_id', $userId)->count();

        $porTipo = RegistroReciclaje::where('usuario_id', $userId)
            ->join('tipos_residuo', 'registros_reciclaje.residuo_id', '=', 'tipos_residuo.id')
            ->select('tipos_residuo.nombre', DB::raw('COUNT(*) as total'))
            ->groupBy('tipos_residuo.nombre')
            ->get();

        $porMes = RegistroReciclaje::where('usuario_id', $userId)
            ->selectRaw('DATE_FORMAT(fecha, "%Y-%m") as mes, YEAR(fecha) as anio, MONTH(fecha) as mes_numero, SUM(puntos_obtenidos) as puntos, COUNT(*) as total')
            ->groupBy('mes', 'anio', 'mes_numero')
            ->orderBy('mes', 'asc')
            ->limit(6)
            ->get()
            ->map(function ($item) {
                if (empty($item->mes)) {
                    $item->mes = now()->format('Y-m');
                    $item->anio = now()->format('Y');
                    $item->mes_numero = now()->format('m');
                }
                return $item;
            });

        $porJornada = RegistroReciclaje::where('usuario_id', $userId)
            ->join('usuarios', 'registros_reciclaje.usuario_id', '=', 'usuarios.id')
            ->select('usuarios.jornada', DB::raw('COUNT(*) as total'))
            ->groupBy('usuarios.jornada')
            ->get();

        $todosUsuarios = Usuario::where('rol', 'user')
            ->orderBy('puntos_bienestar', 'desc')
            ->get();

        $posicion = ($todosUsuarios->search(fn ($u) => $u->id === $userId) ?: 0) + 1;
        $totalUsuarios = $todosUsuarios->count();
        $top10 = $todosUsuarios->take(10)->map(fn ($u) => [
            'nombre' => $u->nombre,
            'puntos' => $u->puntos_bienestar ?? 0,
        ])->toArray();

        $estadisticas = [
            'total_reciclajes' => $totalReciclajes,
            'total_puntos' => $usuario->puntos_bienestar ?? 0,
            'por_tipo_residuo' => $porTipo,
            'por_mes' => $porMes,
            'por_jornada' => $porJornada,
            'ranking' => [
                'posicion' => $posicion,
                'total_usuarios' => $totalUsuarios,
                'top10' => $top10,
            ],
        ];

        return view('clasificacion.estadisticas', compact('estadisticas'));
    }

    public function clasificar(Request $request)
    {
        $request->validate([
            'imagen' => 'required|image|max:10240',
        ]);

        $imageFile = $request->file('imagen');
        $imagePath = 'clasificaciones/'.time().'_'.$imageFile->getClientOriginalName();
        Storage::disk('public')->put($imagePath, file_get_contents($imageFile));

        try {
            $response = $this->callRoboflowWorkflow(
                base64_encode(file_get_contents($imageFile))
            );

            if ($response->successful()) {
                $data = $response->json();

                return $this->procesarResultado($data, $imagePath);
            }
        } catch (\Exception $e) {
            $this->audit->logCustom('clasificacion_error', $e->getMessage());
        }

        return back()->with('error', 'Error al clasificar la imagen.');
    }

    public function clasificarImagen(Request $request)
    {
        $request->validate([
            'imagen' => 'required|string',
        ]);

        $imageData = $request->input('imagen');
        $imageBase64 = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);

        try {
            $response = $this->callRoboflowWorkflow($imageBase64);

            Log::info('roboflow_response', [
                'status' => $response->status(),
                'body' => collect($response->json('outputs'))->map(fn ($o) => collect($o)->except('output_image')->toArray())->all(),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $predictions = $this->extractPredictions($data);
                $minConfidence = $this->settings->get('min_confidence_threshold', 0.5);

                $bestClassId = '';
                $bestConfidence = 0;

                foreach ($predictions as [$classId, $confidence]) {
                    $classId = strtolower($classId);
                    if (isset($this->binMappings[$classId]) && $confidence >= $minConfidence && $confidence > $bestConfidence) {
                        $bestClassId = $classId;
                        $bestConfidence = $confidence;
                    }
                }

                if ($bestClassId !== '') {
                    $tipoResiduo = TipoResiduo::where('clase_yolo', $bestClassId)->first();
                    $binColor = $this->binMappings[$bestClassId] ?? 'negro';
                    $contenedor = $binColor ? Contenedor::where('color', $binColor)->first() : null;
                    $esEspecial = is_null($binColor);

                    return response()->json([
                        'success' => true,
                        'residuo' => [
                            'id' => $tipoResiduo?->id,
                            'nombre' => $this->classNames[$bestClassId] ?? $bestClassId,
                            'clase_yolo' => $bestClassId,
                        ],
                        'contenedor' => [
                            'id' => $contenedor?->id,
                            'color' => $binColor,
                            'descripcion' => $contenedor?->descripcion ?? '',
                        ],
                        'es_especial' => $esEspecial,
                        'mensaje_especial' => $esEspecial ? 'Residuo especial. No depositarlo en canecas comunes. Debe llevarse a un punto de recolección autorizado (gestor de Respels o Punto Posconsumo RAEE).' : null,
                        'confianza' => $bestConfidence,
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'No se detectaron residuos válidos.',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al clasificar: '.$e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => false,
            'message' => 'Error al conectar con el servicio de clasificación.',
        ], 500);
    }

    private function callRoboflowWorkflow(string $imageBase64)
    {
        $url = $this->apiUrl ?? 'https://detect.roboflow.com/infer/workflows/recigestordetectoryolo11/clasificador-de-basura-para-laravel-1782338383962';

        return Http::timeout(60)->post($url, [
            'api_key' => $this->apiKey,
            'inputs' => [
                'image' => [
                    'type' => 'base64',
                    'value' => $imageBase64,
                ],
            ],
        ]);
    }

    private function extractPredictions(array $data): array
    {
        $raw = null;

        // Workflow format: outputs[0].predictions.predictions (classification wrapper)
        $outputs = $data['outputs'] ?? [];
        $output = is_array($outputs) && isset($outputs[0]) ? $outputs[0] : null;

        if ($output && isset($output['predictions'])) {
            $pred = $output['predictions'];
            // Classification workflow wraps predictions inside a metadata object
            if (is_array($pred) && isset($pred['predictions'])) {
                $raw = $pred['predictions'];
            } else {
                $raw = $pred;
            }
        }

        if (! is_array($raw) || empty($raw)) {
            return [];
        }

        $result = [];
        foreach ($raw as $p) {
            if (is_array($p) && isset($p['class'])) {
                $result[] = [$p['class'], $p['confidence'] ?? 0];
            }
        }

        return $result;
    }

    public function procesar(Request $request)
    {
        $request->validate([
            'tipo_residuo' => 'required|string',
            'contenedor_id' => 'nullable|integer|exists:contenedores,id',
            'observaciones' => 'nullable|string|max:500',
        ]);

        $usuario = auth()->user();
        $claseYolo = $request->tipo_residuo;
        $tipoResiduo = TipoResiduo::where('clase_yolo', $claseYolo)->first();

        if (! $tipoResiduo) {
            return response()->json([
                'success' => false,
                'message' => 'Tipo de residuo no válido.',
            ], 422);
        }

        $esEspecial = in_array($claseYolo, ['06_peligroso', '07_electronico']);
        $contenedor = $request->contenedor_id ? Contenedor::find($request->contenedor_id) : null;

        if (! $esEspecial && ! $contenedor) {
            return response()->json([
                'success' => false,
                'message' => 'Se requiere un contenedor para este tipo de residuo.',
            ], 422);
        }

        $registro = RegistroReciclaje::create([
            'usuario_id' => $usuario->id,
            'residuo_id' => $tipoResiduo->id,
            'contenedor_id' => $contenedor?->id,
            'cantidad' => 1,
            'puntos_obtenidos' => 0,
            'observaciones' => $request->observaciones,
        ]);

        $this->pointService->depositar($registro);

        $usuario->refresh();

        return response()->json([
            'success' => true,
            'puntos_obtenidos' => $registro->puntos_obtenidos ?? 0,
            'puntos_totales' => $usuario->puntos_bienestar,
            'depositos_acumulados' => $registro->puntos_obtenidos > 0 ? 0 : ($this->getDepositosAcumulados($usuario->id, $tipoResiduo->id)),
            'depositos_necesarios' => $this->settings->get('depositos_por_ciclo', 5),
        ]);
    }

    private function getDepositosAcumulados(int $userId, int $tipoResiduoId): int
    {
        $ciclo = CicloReciclaje::where('usuario_id', $userId)
            ->where('residuo_id', $tipoResiduoId)
            ->whereNull('fecha_fin')
            ->first();

        return $ciclo ? $ciclo->depositos_acumulados : 0;
    }

    private function procesarResultado($data, $imagePath)
    {
        $predictions = $this->extractPredictions($data);
        $minConfidence = $this->settings->get('min_confidence_threshold', 0.5);

        $resultados = [];
        foreach ($predictions as [$classId, $confidence]) {
            $classId = strtolower($classId);

            if (! array_key_exists($classId, $this->binMappings) || $confidence < $minConfidence) {
                continue;
            }

            $tipoResiduo = TipoResiduo::where('clase_yolo', $classId)->first();
            $binColor = $this->binMappings[$classId] ?? 'negro';
            $contenedor = $binColor ? Contenedor::where('color', $binColor)->first() : null;

            $registro = RegistroReciclaje::create([
                'usuario_id' => auth()->id(),
                'residuo_id' => $tipoResiduo?->id,
                'contenedor_id' => $contenedor?->id,
                'cantidad' => 1,
                'puntos_obtenidos' => 0,
                'confidence_score' => $confidence,
                'observaciones' => 'Clasificación automática - '.$imagePath,
            ]);

            if ($tipoResiduo) {
                $this->pointService->depositar($registro);
            }

            $resultados[] = [
                'tipo' => $this->classNames[$classId] ?? $classId,
                'confianza' => round($confidence * 100, 1),
                'caneca' => $binColor,
            ];
        }

        if (empty($resultados)) {
            return back()->with('warning', 'No se detectaron residuos válidos.');
        }

        return view('clasificacion.resultado', [
            'resultados' => $resultados,
            'imagen' => $imagePath,
        ]);
    }
}

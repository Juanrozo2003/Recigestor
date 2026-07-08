<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\LogAcceso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    /**
     * Muestra el formulario de registro
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Procesa el registro de nuevo usuario
     */
    public function register(Request $request)
    {
        Log::info('=== INICIO PROCESO REGISTRO ===', [
            'correo' => $request->correo,
            'ip' => $request->ip()
        ]);

        // Ejecutar todas las validaciones
        $validator = $this->validateRegistration($request);
        
        if ($validator->fails()) {
            Log::warning('Validación de registro fallida', [
                'errores' => $validator->errors()->toArray()
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return back()
                ->withErrors($validator)
                ->withInput($request->except(['clave', 'clave_confirmation']));
        }

        // Verificar si el correo ya existe
        if ($this->emailExists($request->correo)) {
            $mensaje = 'El correo electrónico ya está registrado.';
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $mensaje
                ], 422);
            }
            
            return back()
                ->withInput($request->except(['clave', 'clave_confirmation']))
                ->withErrors(['correo' => $mensaje]);
        }

        // Crear el usuario
        try {
            $usuario = $this->createUser($request);
            Log::info('Usuario creado exitosamente', [
                'usuario_id' => $usuario->id,
                'correo' => $usuario->correo
            ]);
        } catch (\Exception $e) {
            Log::error('Error al crear usuario: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            $mensaje = 'Error al crear la cuenta. Por favor, intenta más tarde.';
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $mensaje
                ], 500);
            }
            
            return back()
                ->withInput($request->except(['clave', 'clave_confirmation']))
                ->withErrors(['error' => $mensaje]);
        }

        // Registrar log de acceso
        $this->logRegistration($usuario, $request);

        // Autenticar al usuario recién creado
        Auth::login($usuario);
        Log::info('Usuario autenticado después del registro', [
            'usuario_id' => $usuario->id
        ]);

        // Mensaje de bienvenida personalizado
        $mensaje = $this->getWelcomeMessage($usuario);

        // Redireccionar según el tipo de solicitud
        return $this->handleRedirect($request, $usuario, $mensaje);
    }

    /**
     * Valida los datos de registro
     */
    private function validateRegistration(Request $request)
    {
        $validator = validator($request->all(), [
            'nombre' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-ZÀ-ÿ\s]+$/'
            ],
            'correo' => [
                'required',
                'email',
                'max:100',
                'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|campusvirtual\.aunarvillavicencio\.edu\.co)$/'
            ],
            'telefono' => [
                'required',
                'regex:/^\d{10}$/'
            ],
            'carrera' => [
                'required',
                'string',
                Rule::in(Usuario::CARRERAS),
            ],
            'semestre' => [
                'required',
                'integer',
                Rule::in(Usuario::SEMESTRES),
            ],
            'jornada' => [
                'required',
                Rule::in(array_keys(Usuario::JORNADA_MAP)),
            ],
            'clave' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^a-zA-Z0-9]/'
            ]
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede exceder los 50 caracteres.',
            'nombre.regex' => 'El nombre solo debe contener letras y espacios.',
            
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'El formato del correo no es válido.',
            'correo.max' => 'El correo no puede exceder los 100 caracteres.',
            'correo.regex' => 'El correo debe ser @gmail.com o @campusvirtual.aunarvillavicencio.edu.co',
            
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.regex' => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
            
            'carrera.required' => 'Por favor selecciona tu carrera.',
            'carrera.in' => 'La carrera seleccionada no es válida.',
            
            'semestre.required' => 'Por favor selecciona tu semestre.',
            'semestre.between' => 'El semestre debe estar entre 1 y 9.',
            
            'jornada.required' => 'Por favor selecciona tu jornada.',
            
            'clave.required' => 'La contraseña es obligatoria.',
            'clave.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'clave.confirmed' => 'Las contraseñas no coinciden.',
            'clave.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula, un número y un símbolo.'
        ]);

        // Validaciones adicionales después de la validación básica
        $validator->after(function ($validator) use ($request) {
            // Validar que la contraseña no contenga palabras comunes
            if ($request->filled('clave')) {
                $this->validatePasswordStrength($request->clave, $request->nombre, $validator);
            }
            
            // Validar que el nombre no contenga números
            if ($request->filled('nombre') && preg_match('/\d/', $request->nombre)) {
                $validator->errors()->add('nombre', 'El nombre no puede contener números.');
            }
            
            // Validar formato específico del teléfono colombiano
            if ($request->filled('telefono')) {
                $this->validatePhoneFormat($request->telefono, $validator);
            }
        });

        return $validator;
    }

    /**
     * Valida la fortaleza de la contraseña
     */
    private function validatePasswordStrength($password, $nombre, $validator)
    {
        // Lista de palabras comunes prohibidas
        $commonWords = [
            'password', '12345678', 'qwerty', 'abc123', 
            'contraseña', 'admin123', 'usuario123', 'recigestor'
        ];
        
        // Verificar palabras comunes
        foreach ($commonWords as $word) {
            if (stripos($password, $word) !== false) {
                $validator->errors()->add(
                    'clave', 
                    'La contraseña no puede contener palabras comunes como "' . $word . '".'
                );
                break;
            }
        }
        
        // Verificar que no contenga el nombre del usuario
        if ($nombre && stripos($password, $nombre) !== false) {
            $validator->errors()->add(
                'clave', 
                'La contraseña no puede contener tu nombre.'
            );
        }
        
        // Verificar que no sea una secuencia simple
        $sequences = ['12345678', 'abcdefgh', 'qwertyui', 'asdfghjk'];
        foreach ($sequences as $seq) {
            if (stripos($password, $seq) !== false) {
                $validator->errors()->add(
                    'clave', 
                    'La contraseña no puede contener secuencias simples.'
                );
                break;
            }
        }
        
        // Verificar caracteres repetidos
        if (preg_match('/(.)\1{2,}/', $password)) {
            $validator->errors()->add(
                'clave', 
                'La contraseña no puede contener caracteres repetidos más de 2 veces.'
            );
        }
    }

    /**
     * Valida el formato del teléfono
     */
    private function validatePhoneFormat($telefono, $validator)
    {
        // Verificar que no empiece con 0
        if (str_starts_with($telefono, '0')) {
            $validator->errors()->add(
                'telefono', 
                'El teléfono no debe empezar con 0.'
            );
        }
        
        // Verificar prefijos válidos colombianos
        $prefijosValidos = [
            '300', '301', '302', '303', '304', '305', 
            '310', '311', '312', '313', '314', '315', '316', '317', '318', '319',
            '320', '321', '322', '323', '350', '351'
        ];
        
        $prefijo = substr($telefono, 0, 3);
        if (!in_array($prefijo, $prefijosValidos)) {
            $validator->errors()->add(
                'telefono', 
                'El prefijo del teléfono no es válido en Colombia.'
            );
        }
        
        // Verificar que no tenga todos los dígitos iguales
        if (preg_match('/^(\d)\1{9}$/', $telefono)) {
            $validator->errors()->add(
                'telefono', 
                'El teléfono no puede tener todos los dígitos iguales.'
            );
        }
    }

    /**
     * Verifica si un correo ya existe
     */
    private function emailExists($correo)
    {
        return Usuario::where('correo', $correo)->exists();
    }

    /**
     * Crea un nuevo usuario en la base de datos
     */
    private function createUser(Request $request)
    {
        return Usuario::create([
            'nombre' => $this->normalizeName($request->nombre),
            'correo' => strtolower(trim($request->correo)),
            'telefono' => trim($request->telefono),
            'clave' => Hash::make($request->clave),
            'semestre' => $request->semestre,
            'carrera' => $request->carrera,
            'jornada' => $request->jornada,
            'puntos_bienestar' => 100, // Puntos de bienvenida
            'rol' => 'estudiante',
            'activo' => true,
            'fecha_registro' => now(),
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null
        ]);
    }

    /**
     * Registra el log de acceso por registro
     */
    private function logRegistration($usuario, Request $request)
    {
        try {
            LogAcceso::registrar($usuario->id, 'Registro nuevo usuario');
        } catch (\Exception $e) {
            Log::error('Error al registrar log de acceso: ' . $e->getMessage());
        }
    }

    /**
     * Genera mensaje de bienvenida personalizado
     */
    private function getWelcomeMessage($usuario)
    {
        $hora = now()->hour;
        
        if ($hora < 12) {
            $saludo = 'Buenos días';
        } elseif ($hora < 18) {
            $saludo = 'Buenas tardes';
        } else {
            $saludo = 'Buenas noches';
        }
        
        $mensajes = [
            "¡{$saludo} {$usuario->nombre}! Bienvenido a Recigestor.",
            "¡Qué gusto tenerte aquí, {$usuario->nombre}!",
            "¡Bienvenido al mundo del reciclaje, {$usuario->nombre}!",
            "¡{$saludo} {$usuario->nombre}! Comienza a reciclar y ganar puntos."
        ];
        
        return $mensajes[array_rand($mensajes)];
    }

    /**
     * Maneja la redirección después del registro
     */
    private function handleRedirect(Request $request, $usuario, $mensaje)
    {
        $redirectUrl = route('login');
        
        // Datos adicionales para la respuesta
        $data = [
            'success' => true,
            'message' => $mensaje,
            'redirect' => $redirectUrl,
            'usuario' => [
                'id' => $usuario->id,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'carrera' => $usuario->carrera,
                'puntos' => $usuario->puntos_bienestar,
                'rol' => $usuario->rol
            ]
        ];

        // Responder según el tipo de solicitud
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($data, 201);
        }

        return redirect($redirectUrl)
            ->with('success', $mensaje)
            ->with('welcome', true)
            ->with('puntos_iniciales', $usuario->puntos_bienestar);
    }

    /**
     * Verifica si un correo es de dominio institucional
     */
    private function isInstitutionalEmail($correo)
    {
        return str_ends_with($correo, '@campusvirtual.aunarvillavicencio.edu.co');
    }

    /**
     * Verifica si un correo es de Gmail
     */
    private function isGmailEmail($correo)
    {
        return str_ends_with($correo, '@gmail.com');
    }

    /**
     * Normaliza el nombre del usuario
     */
    private function normalizeName($nombre)
    {
        // Convertir a título (primera letra de cada palabra en mayúscula)
        $nombre = mb_convert_case(trim($nombre), MB_CASE_TITLE, 'UTF-8');
        
        // Eliminar espacios múltiples
        $nombre = preg_replace('/\s+/', ' ', $nombre);
        
        return $nombre;
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\RegistroReciclaje;
use App\Models\LogAcceso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PerfilController extends Controller
{
    /**
     * Constructor - Aplicar middleware de autenticación
     */
    public static function middleware(): array
    {
        return [
            'auth',      // Aplica el middleware 'auth' a todos los métodos
        ];
    }
    /**
     * Muestra el perfil del usuario
     */
    public function index()
    {
        $usuario = Auth::user();
        
        // Obtener historial de reciclaje (últimos 5)
        $historial = RegistroReciclaje::with(['tipoResiduo', 'contenedor'])
            ->where('usuario_id', $usuario->id)
            ->orderBy('fecha', 'desc')
            ->limit(5)
            ->get();
        
        // Estadísticas
        $totalReciclajes = RegistroReciclaje::where('usuario_id', $usuario->id)->count();
        $totalPuntos = $usuario->puntos_bienestar ?? 0;
        
        LogAcceso::registrar($usuario->id, 'Acceso a perfil de usuario');        

        return view('perfil.index', compact(
            'usuario', 
            'historial', 
            'totalReciclajes', 
            'totalPuntos', 
        ));
    }
    
    /**
     * Muestra formulario de edición de perfil
     */
    public function edit()
    {
        $usuario = Auth::user();
        return view('perfil.editar', compact('usuario'));
    }
    
    /**
     * Actualiza la información del perfil
     */
    public function update(Request $request)
    {
        $usuario = Auth::user();
        
        $request->validate([
            'nombre' => 'required|string|max:50|regex:/^[a-zA-ZÀ-ÿ\s]+$/',
            'telefono' => 'nullable|string|max:20|regex:/^\d{10}$/',
            'semestre' => ['nullable', 'integer', Rule::in(Usuario::SEMESTRES)],
            'carrera' => ['nullable', Rule::in(Usuario::CARRERAS)],
            'jornada' => ['nullable', Rule::in(array_keys(Usuario::JORNADA_MAP))]
        ], [
            'nombre.regex' => 'El nombre solo debe contener letras y espacios',
            'telefono.regex' => 'El teléfono debe tener exactamente 10 dígitos'
        ]);
        
        $usuario->update([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'semestre' => $request->semestre,
            'carrera' => $request->carrera,
            'jornada' => $request->jornada
        ]);
        
        LogAcceso::registrar($usuario->id, 'Actualización de perfil');

        return redirect()->route('perfil.index')
            ->with('success', 'Perfil actualizado correctamente');
    }
    
    /**
     * Cambiar contraseña
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[\W_]/'
            ]
        ], [
            'new_password.regex' => 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un símbolo'
        ]);
        
        $usuario = Auth::user();
        
        if (!Hash::check($request->current_password, $usuario->clave)) {
            return back()->with('error', 'La contraseña actual es incorrecta');
        }
        
        // Verificar que no contenga palabras comunes
        $comunes = ['password', '12345678', 'abc123', strtolower($usuario->nombre)];
        foreach ($comunes as $comun) {
            if (stripos($request->new_password, $comun) !== false) {
                return back()->with('error', 'La contraseña no puede contener palabras comunes ni tu nombre');
            }
        }
        
        $usuario->update([
            'clave' => Hash::make($request->new_password)
        ]);
        
        LogAcceso::registrar($usuario->id, 'Cambio de contraseña');
        
        return redirect()->route('perfil.index')
            ->with('success', 'Contraseña actualizada correctamente');
    }
    
    /**
     * Obtener puntos del usuario (API)
     */
    public function obtenerPuntos()
    {
        $usuario = Auth::user();
        
        return response()->json([
            'puntos' => $usuario->puntos_bienestar ?? 0,
            'ultima_actualizacion' => now()->format('Y-m-d H:i:s')
        ]);
    }
}
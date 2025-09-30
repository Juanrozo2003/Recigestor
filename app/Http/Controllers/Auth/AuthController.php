<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de login (vista)
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Procesa el login con AJAX y devuelve JSON para SweetAlert
     */
    public function login(Request $request)
    {
        // Validación de campos (correo y password)
        $credentials = $request->validate([
            'correo' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Intentar autenticación con los campos personalizados
        if (Auth::attempt([
            'correo' => $request->correo,
            'password' => $request->password,
        ])) {
            // Regenera la sesión por seguridad
            $request->session()->regenerate();

            $usuario = Auth::user(); // Obtiene el usuario autenticado

            return response()->json([
                'status' => 'success',
                'message' => "¡Bienvenido, {$usuario->nombre}!",
                'redirect' => route('perfil'), // Redirige al perfil
            ]);
        }

        // Si falla la autenticación
        return response()->json([
            'status' => 'error',
            'message' => 'Correo o contraseña incorrectos.',
        ]);
    }

    /**
     * Cierra la sesión del usuario
     */
    public function logout(Request $request)
    {
        Auth::logout(); // Cierra la sesión

        // Invalida y regenera la sesión
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}

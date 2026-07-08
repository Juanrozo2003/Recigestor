<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\LogAcceso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = [
            'correo' => $request->correo,
            'password' => $request->password
        ];

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario) {
            LogAcceso::registrar(null, 'Intento de login con correo inexistente: ' . $request->correo);
            return back()->withErrors([
                'correo' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
            ])->withInput($request->except('password'));
        }

        if (!$usuario->isActive()) {
            LogAcceso::registrar($usuario->id, 'Intento de login con cuenta inactiva');
            return back()->withErrors([
                'correo' => 'Tu cuenta ha sido desactivada. Contacta al administrador.',
            ])->withInput($request->except('password'));
        }

        if ($usuario->isBlocked()) {
            LogAcceso::registrar($usuario->id, 'Intento de login con cuenta bloqueada');
            $tiempoRestante = now()->diffInMinutes($usuario->bloqueado_hasta);
            return back()->withErrors([
                'correo' => "Tu cuenta está bloqueada. Intenta nuevamente en {$tiempoRestante} minutos.",
            ])->withInput($request->except('password'));
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $usuario->update([
                'intentos_fallidos' => 0,
                'ultimo_login' => now(),
                'bloqueado_hasta' => null
            ]);

            LogAcceso::registrar($usuario->id, 'Login exitoso');
            
            Log::info('Login exitoso', [
                'usuario_id' => $usuario->id, 
                'nombre' => $usuario->nombre,
                'rol' => $usuario->rol
            ]);

            return redirect()->intended(route('dashboard'));
        }

        $this->handleFailedLogin($usuario);
        LogAcceso::registrar($usuario->id, 'Intento fallido de login');

        $maxAttempts = 5;
        $intentosRestantes = max(0, $maxAttempts - $usuario->intentos_fallidos);
        
        return back()->withErrors([
            'password' => "Credenciales incorrectas. Te quedan {$intentosRestantes} intentos.",
        ])->withInput($request->except('password'));
    }

    private function handleFailedLogin($usuario)
    {
        $usuario->increment('intentos_fallidos');
        
        $maxAttempts = 5;
        
        if ($usuario->intentos_fallidos >= $maxAttempts) {
            $blockTime = 30;
            $usuario->update([
                'bloqueado_hasta' => now()->addMinutes($blockTime)
            ]);
            
            LogAcceso::registrar($usuario->id, 'Cuenta bloqueada por exceder intentos');
        }
    }

    public function logout(Request $request)
    {
        $usuarioId = Auth::id();
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($usuarioId) {
            LogAcceso::registrar($usuarioId, 'Logout');
        }

        return redirect('/')->with('success', 'Has cerrado sesión correctamente.');
    }
}

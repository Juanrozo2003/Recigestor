<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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
     * Procesa el registro
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:usuarios,correo',
            'telefono' => 'required|string|max:15',
            'password' => 'required|string|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();

            //return back()->withErrors($validator)->withInput();
        }

        try {
        Usuario::create([
            'nombre'   => $request->nombre,
            'correo'   => $request->correo,
            'telefono' => $request->telefono,
            'clave'    => Hash::make($request->password),
            'puntos_acumulados' => 0,
            'rol' => 'usuario',
            'fecha_registro' => now(),
            'estado' => 'activo',
        ]);

        return redirect()->route('login')->with('success', 'Registro exitoso. Ahora puedes iniciar sesión.');
    } catch (\Exception $e) {
        // Captura cualquier error que ocurra e informa al usuario
        return redirect()->back()
            ->with('error', 'Ocurrió un error al registrar el usuario: ' . $e->getMessage())
            ->withInput();
    }
    }
}

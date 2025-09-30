<?php
// app/Http/Controllers/ClasificacionController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Clasificacion; // ¡Importante agregar esta línea!

class ClasificacionController extends Controller
{
    public function index()
    {
        return view('clasificacion.index');
    }

    public function clasificar(Request $request)
    {
        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            // Enviar imagen a FastAPI
            $response = Http::timeout(30)
                ->attach(
                    'file', 
                    file_get_contents($request->file('imagen')),
                    $request->file('imagen')->getClientOriginalName()
                )
                ->post('http://localhost:8000/clasificar'); // Ajusta la URL

            if ($response->successful()) {
                $resultado = $response->json();
                
                // Guardar en base de datos
                $clasificacion = Clasificacion::create([
                    'usuario_id' => auth()->id(),
                    'resultados' => $resultado,
                    'imagen_path' => $request->file('imagen')->store('clasificaciones')
                ]);

                return view('clasificacion.resultado', [
                    'resultado' => $resultado,
                    'clasificacion' => $clasificacion
                ]);
            }

            return back()->with('error', 'Error en el servidor de clasificación');

        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
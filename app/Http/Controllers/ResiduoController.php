<?php

namespace App\Http\Controllers;

use App\Models\Residuo;
use Illuminate\Http\Request;

class ResiduoController extends Controller
{
    public function index()
    {
        $residuos = Residuo::all();
        return view('residuos.index', compact('residuos'));
    }

    public function create()
    {
        return view('residuos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria' => 'required|string',
        ]);

        Residuo::create($request->all());

        return redirect()->route('residuos.index')->with('success', 'Residuo creado exitosamente.');
    }

    public function edit(Residuo $residuo)
    {
        return view('residuos.edit', compact('residuo'));
    }

    public function update(Request $request, Residuo $residuo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria' => 'required|string',
        ]);

        $residuo->update($request->all());

        return redirect()->route('residuos.index')->with('success', 'Residuo actualizado exitosamente.');
    }

    public function destroy(Residuo $residuo)
    {
        $residuo->delete();
        return redirect()->route('residuos.index')->with('success', 'Residuo eliminado exitosamente.');
    }
}
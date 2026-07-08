<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contenedor;
use App\Models\TipoResiduo;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AdminCatalogoController extends Controller
{
    public function __construct(
        private AuditService $audit
    ) {}

    public function tipos()
    {
        $tipos = TipoResiduo::orderBy('nombre')->get();

        return view('admin.catalogos.tipos', compact('tipos'));
    }

    public function storeTipo(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:tipos_residuo,nombre',
            'clase_yolo' => 'nullable|string|max:50',
        ]);

        TipoResiduo::create($request->only(['nombre', 'clase_yolo']));
        $this->audit->log('catalogo_creado', 'Tipo de residuo: '.$request->nombre);

        return redirect()->route('admin.catalogos.tipos')->with('success', 'Tipo de residuo creado.');
    }

    public function updateTipo(Request $request, TipoResiduo $tipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:50|unique:tipos_residuo,nombre,'.$tipo->id,
            'clase_yolo' => 'nullable|string|max:50',
        ]);

        $tipo->update($request->only(['nombre', 'clase_yolo']));
        $this->audit->log('catalogo_actualizado', 'Tipo de residuo: '.$tipo->nombre);

        return redirect()->route('admin.catalogos.tipos')->with('success', 'Tipo de residuo actualizado.');
    }

    public function destroyTipo(TipoResiduo $tipo)
    {
        $tipo->delete();
        $this->audit->log('catalogo_eliminado', 'Tipo de residuo: '.$tipo->nombre);

        return redirect()->route('admin.catalogos.tipos')->with('success', 'Tipo de residuo eliminado.');
    }

    public function contenedores()
    {
        $contenedores = Contenedor::orderBy('color')->get();
        $tiposResiduo = TipoResiduo::orderBy('nombre')->get();

        return view('admin.catalogos.contenedores', compact('contenedores', 'tiposResiduo'));
    }

    public function storeContenedor(Request $request)
    {
        $request->validate([
            'color' => 'required|string|in:blanco,verde,negro',
            'descripcion' => 'required|string|max:100',
            'puntos_base' => 'required|integer|min:0',
            'residuos' => 'nullable|array',
            'residuos.*' => 'exists:tipos_residuo,id',
        ]);

        $contenedor = Contenedor::create($request->only(['color', 'descripcion', 'puntos_base']));

        if ($request->has('residuos')) {
            $contenedor->residuos()->sync($request->residuos);
        }

        $this->audit->log('catalogo_creado', 'Contenedor: '.$contenedor->color.' ('.$contenedor->descripcion.')');

        return redirect()->route('admin.catalogos.contenedores')->with('success', 'Contenedor creado.');
    }

    public function updateContenedor(Request $request, Contenedor $contenedor)
    {
        $request->validate([
            'color' => 'required|string|in:blanco,verde,negro',
            'descripcion' => 'required|string|max:100',
            'puntos_base' => 'required|integer|min:0',
            'residuos' => 'nullable|array',
            'residuos.*' => 'exists:tipos_residuo,id',
        ]);

        $contenedor->update($request->only(['color', 'descripcion', 'puntos_base']));
        $contenedor->residuos()->sync($request->residuos ?? []);

        $this->audit->log('catalogo_actualizado', 'Contenedor: '.$contenedor->color.' ('.$contenedor->descripcion.')');

        return redirect()->route('admin.catalogos.contenedores')->with('success', 'Contenedor actualizado.');
    }

    public function destroyContenedor(Contenedor $contenedor)
    {
        $contenedor->delete();
        $this->audit->log('catalogo_eliminado', 'Contenedor: '.$contenedor->color.' (ID: '.$contenedor->id.')');

        return redirect()->route('admin.catalogos.contenedores')->with('success', 'Contenedor eliminado.');
    }
}

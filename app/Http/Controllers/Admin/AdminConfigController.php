<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use App\Http\Requests\Admin\UpdateSettingsRequest;

class AdminConfigController extends Controller
{
    public function __construct(
        private SettingsService $settings
    ) {}

    public function index()
    {
        $configs = $this->settings->getAll();
        return view('admin.configuracion.index', compact('configs'));
    }

    public function update(UpdateSettingsRequest $request)
    {
        $this->settings->update($request->validated());

        return redirect()->route('admin.configuracion.index')
            ->with('success', 'Configuración actualizada.');
    }
}

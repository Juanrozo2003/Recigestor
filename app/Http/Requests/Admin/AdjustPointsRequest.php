<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdjustPointsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'usuario_id' => 'required|exists:usuarios,id',
            'puntos' => 'required|integer',
            'motivo' => 'required|string|max:500',
            'tipo' => 'nullable|in:ganado,perdido,ajuste',
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'Selecciona un usuario.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',
            'puntos.required' => 'Los puntos son obligatorios.',
            'puntos.integer' => 'Los puntos deben ser un número entero.',
            'motivo.required' => 'El motivo es obligatorio.',
            'motivo.max' => 'El motivo no debe exceder los 500 caracteres.',
        ];
    }
}

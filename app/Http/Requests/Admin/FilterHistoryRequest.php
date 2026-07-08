<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Usuario;

class FilterHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha_desde' => 'nullable|date',
            'fecha_hasta' => 'nullable|date|after_or_equal:fecha_desde',
            'semestre' => ['nullable', 'integer', Rule::in(Usuario::SEMESTRES)],
            'carrera' => ['nullable', Rule::in(Usuario::CARRERAS)],
            'jornada' => ['nullable', Rule::in(array_keys(Usuario::JORNADA_MAP))],
            'tipo_residuo' => 'nullable|exists:tipos_residuo,id',
            'caneca_id' => 'nullable|exists:contenedores,id',
            'usuario' => 'nullable|string|max:255',
            'confidence_min' => 'nullable|numeric|min:0|max:1',
            'confidence_max' => 'nullable|numeric|min:0|max:1|gte:confidence_min',
        ];
    }
}

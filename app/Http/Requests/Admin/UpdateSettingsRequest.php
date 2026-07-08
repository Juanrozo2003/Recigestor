<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isRoot();
    }

    public function rules(): array
    {
        return [
            'min_confidence_threshold' => 'required|numeric|min:0|max:1',
            'operational_hours_start' => 'required|string',
            'operational_hours_end' => 'required|string',
            'max_daily_deposits' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'min_confidence_threshold.required' => 'El umbral de confianza es obligatorio.',
            'min_confidence_threshold.numeric' => 'Debe ser un número.',
            'min_confidence_threshold.min' => 'Debe ser al menos 0.',
            'min_confidence_threshold.max' => 'No puede ser mayor a 1.',
            'operational_hours_start.required' => 'La hora de inicio es obligatoria.',
            'operational_hours_end.required' => 'La hora de fin es obligatoria.',
            'max_daily_deposits.required' => 'El máximo de depósitos diarios es obligatorio.',
            'max_daily_deposits.integer' => 'Debe ser un número entero.',
            'max_daily_deposits.min' => 'Debe ser al menos 1.',
        ];
    }
}

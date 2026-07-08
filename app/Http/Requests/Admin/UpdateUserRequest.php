<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Usuario;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isAdmin = auth()->user()->isRoot();
        $userId = $this->route('usuario')?->id ?? $this->route('usuario');

        $rules = [
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'semestre' => ['nullable', 'integer', Rule::in(Usuario::SEMESTRES)],
            'jornada' => ['nullable', Rule::in(array_keys(Usuario::JORNADA_MAP))],
            'new_password' => [
                'nullable', 'string', 'min:8',
                'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[\W_]/'
            ],
        ];

        if ($isAdmin) {
            $rules['correo'] = 'required|email|unique:usuarios,correo,' . $userId . ',id|max:255';
            $rules['rol'] = 'required|in:root,auxiliar,docente,user';
            $rules['carrera'] = ['nullable', Rule::in(Usuario::CARRERAS)];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.unique' => 'Ya existe otro usuario con ese correo.',
            'correo.email' => 'El correo debe ser válido.',
            'rol.required' => 'El rol es obligatorio.',
            'rol.in' => 'El rol seleccionado no es válido.',
            'new_password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'new_password.regex' => 'La contraseña debe contener mayúscula, minúscula, número y símbolo.',
        ];
    }
}

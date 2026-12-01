<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Laravel se encarga de ejecutar estas reglas antes de entrar en el
 * método del controlador. Si lgo falla, redirige atrás con los errores
 *  y los datos escritos, sin que el controlador llegue a ejecutarse.
 */
class EspecialidadRequest extends FormRequest {

    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        $especialidad = $this->route('especialidad');
        return [
            'nombre_especialidad' => [
                'required',
                'string',
                'max:50',
                Rule::unique('especialidades', 'nombre_especialidad')->ignore($especialidad?->id)
            ],
            
            'precio_base' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999',
                'decimal:0,2'
            ],
        ];
    }

    public function messages(): array {
        return [
            'nombre_especialidad.required' => 'El nombre de la especialidad es obligatorio.',
            'nombre_especialidad.string' => 'El nombre de la especialidad debe ser una cadena de texto.',
            'nombre_especialidad.max' => 'El nombre de la especialidad no puede tener más de 50 caracteres.',
            'nombre_especialidad.unique' => 'El nombre de la especialidad ya está en uso.',

            'precio_base.required' => 'El precio base es obligatorio.',
            'precio_base.numeric' => 'El precio base debe ser un número.',
            'precio_base.min' => 'El precio base no puede ser negativo.',
            'precio_base.max' => 'El precio base no puede superar los 9.999.999.',
            'precio_base.decimal' => 'El precio base debe tener como máximo 2 decimales.'
        ];
    }
}


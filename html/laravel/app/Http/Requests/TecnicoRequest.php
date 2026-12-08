<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


 // Los técnicos tiene 2 registros: su cuenta de acceso y su ficha de "técnico" que contiene información adicional.
 // El FormRequest valida los campos de los 2 registros, y además valida que el email sea único en la tabla de usuarios.
 

class TecnicoRequest extends FormRequest {
    
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {

        $tecnico = $this->route('tecnico'); // Obtiene el técnico de la ruta, si existe (para edición)
        $reglaPassword = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'nombre_completo' => ['required', 'string', 'max:100'],
            'especialidad_id' => ['required', 'exists:especialidades,id'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('usuarios', 'email')->ignore($tecnico?->usuario_id) // Ignora el email del técnico actual si es edición
            ],
            // La contraseña es requerida solo en creación, y opcional en edición. Si se proporciona, debe tener al menos 6 caracteres y coincidir con la confirmación.
            'password' => [$reglaPassword, 'string', 'min:6', 'confirmed'],
        ];
    }

    public function messages(): array {
        return [
            'nombre_completo.required' => 'El nombre del técnico es obligatorio.',
            'nombre_completo.max' => 'El nombre del técnico no puede exceder los 100 caracteres.',
            'especialidad_id.required' => 'La especialidad es obligatoria.',
            'especialidad_id.exists' => 'La especialidad seleccionada no es válida.',
            'telefono.max' => 'El teléfono no puede exceder los 20 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser una dirección válida.',
            'email.unique' => 'El correo electrónico ya está en uso.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ];
    }
}
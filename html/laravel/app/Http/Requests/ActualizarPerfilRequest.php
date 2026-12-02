<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ActualizarPerfilRequest extends FormRequest
{
    // Cualquier usuario autenticado puede editar su propio perfil (la ruta ya exige 'auth')
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            // El email no puede repetirse, salvo el del propio usuario
            'email' => ['required', 'email', 'max:100', Rule::unique('usuarios', 'email')->ignore($this->user()->id)],
            'telefono' => ['nullable', 'string', 'max:20'],
            // La contraseña es opcional: si se cambia, hay que dar la actual y confirmar la nueva
            'password_actual' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Ese correo electrónico ya lo usa otro usuario.',
            'password_actual.required_with' => 'Para cambiar la contraseña tienes que escribir la actual.',
            'password_actual.current_password' => 'La contraseña actual no es correcta.',
            'password.confirmed' => 'La nueva contraseña y su confirmación no coinciden.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
        ];
    }
}
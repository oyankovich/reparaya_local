<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarPerfilRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    // Formulario con los datos del usuario conectado
    public function edit()
    {
        return view('perfil.edit', ['usuario' => Auth::user()]);
    }

    // Guarda los cambios. Cuando llega aquí, los datos ya están validados por ActualizarPerfilRequest
    public function update(ActualizarPerfilRequest $request)
    {
        $usuario = $request->user();
        $datos = $request->validated();

        $usuario->nombre = $datos['nombre'];
        $usuario->email = $datos['email'];
        $usuario->telefono = $datos['telefono'] ?? null;

        // Solo se cambia la contraseña si se ha escrito una nueva
        if (!empty($datos['password'])) {
            $usuario->password = Hash::make($datos['password']);
        }

        $usuario->save();

        return redirect()->route('perfil.edit')->with('success', 'Tus datos se han actualizado correctamente.');
    }
}
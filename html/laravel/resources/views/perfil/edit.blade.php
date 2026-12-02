@extends('layouts.app')

@section('title', 'Mi perfil - ReparaYa')

@section('content')
    <h1>Mi perfil</h1>

    <form method="POST" action="{{ route('perfil.update') }}">
        @csrf
        @method('PUT')

        <h2>Datos personales</h2>

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $usuario->nombre) }}" required>
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" name="email" id="email" value="{{ old('email', $usuario->email) }}" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" name="telefono" id="telefono" value="{{ old('telefono', $usuario->telefono) }}">
        </div>

        <h2 style="margin-top: 25px;">Cambiar contraseña</h2>
        <p>Déjalo en blanco si no quieres cambiarla.</p>

        <div class="form-group">
            <label for="password_actual">Contraseña actual</label>
            <input type="password" name="password_actual" id="password_actual" autocomplete="current-password">
        </div>

        <div class="form-group">
            <label for="password">Nueva contraseña</label>
            <input type="password" name="password" id="password" autocomplete="new-password">
        </div>

        <div class="form-group">
            <label for="password_confirmation">Repite la nueva contraseña</label>
            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password">
        </div>

        <button type="submit" class="btn">Guardar cambios</button>
    </form>
@endsection
<div class="form-group">
    <label for="nombre_completo">Nombre Completo</label>
    <input type="text" id="nombre_completo" name="nombre_completo" maxlength="100" required
        value="{{ old('nombre_completo', $tecnico->nombre_completo) }}">
</div>

<div class="form-group">
    <label for="especialidad_id">Especialidad</label>
    <select id="especialidad_id" name="especialidad_id" required>
        <option value="">Seleccione una especialidad</option>
        @foreach ($especialidades as $especialidad)
            <option value="{{ $especialidad->id }}"
                @selected(old('especialidad_id', $tecnico->especialidad_id) == $especialidad->id)>
                {{ $especialidad->nombre_especialidad }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="telefono">Teléfono</label>
    <input type="text" id="telefono" name="telefono" maxlength="20"
        value="{{ old('telefono', $tecnico->usuario?->telefono) }}">

</div>

<div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="100" required
        value="{{ old('email', $tecnico->usuario?->email) }}">
</div>

<div class="form-group">
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" minlength="6" @required(!$tecnico->exists)>
</div>

<div class="form-group">
    <label for="password_confirmation">Confirmar Contraseña</label>
    <input type="password" id="password_confirmation" name="password_confirmation" minlength="6"
        @required(!$tecnico->exists)>
</div>
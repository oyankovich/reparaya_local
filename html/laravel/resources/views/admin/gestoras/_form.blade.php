<div class="form-group">
    <label for="nombre_empresa">Nombre de la empresa</label>
    <input type="text" id="nombre_empresa" name="nombre_empresa" maxlength="150" required value="{{ old('nombre_empresa', $gestora->nombre_empresa) }}">
</div>


<div class="form-group">
    <label for="cif">CIF</label>
    <input type="text" id="cif" name="cif" maxlength="20" required value="{{ old('cif', $gestora->cif) }}">
</div>

<div class="form-group">
    <label for="telefono">Teléfono (opcional)</label>
        <input type="text" id="telefono" name="telefono" maxlength="20" value="{{ old('telefono', $gestora->telefono) }}">
</div>

<div class="form-group">
    <label for="porcentaje_comision">Porcentaje de comisión (%)</label>
    <input type="number" id="porcentaje_comision" name="porcentaje_comision" step="0.01" min="0" max="100" required value="{{ old('porcentaje_comision', $gestora->porcentaje_comision) }}">
</div>

<h3>Cuenta de acceso</h3>

<div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="100" required value="{{ old('email', $gestora->usuario?->email) }}">
</div>

<div class="form-group">
    <label for="password">
        Contraseña
        @if($gestora->exists)
            (Dejar vacía para mantener la actual)
        @endif
    </label>
    <input type="password" id="password" name="password" minlength="6" @required(!$gestora->exists)>
</div>

<div class="form-group">
    <label for="password_confirmation">Repite la contraseña</label>
    <input type="password" id="password_confirmation" name="password_confirmation" minlength="6" @required(!$gestora->exists)>
</div>
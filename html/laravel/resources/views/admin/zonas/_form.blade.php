<div class="form-group">
    <label for="nombre">Nombre de la zona</label>
    <input type="text" id="nombre" name="nombre" maxlength="100" required value="{{ old('nombre', $zona->nombre) }}">
</div>
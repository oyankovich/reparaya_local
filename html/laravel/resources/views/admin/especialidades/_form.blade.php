{{-- 
    Formulario para crear o editar una especialidad.
    Se utiliza en las vistas de creación y edición de especialidades. 
--}}

<div class="form-group">
    <label for="nombre_especialidad">Nombre del servicio</label>
    <input type="text" name="nombre_especialidad" id="nombre_especialidad" maxlength="50" required 
        value="{{ old('nombre_especialidad', $especialidad->nombre_especialidad ?? '') }}">
</div>

<div class="form-group">
    <label for="precio_base">Precio base (€)</label>
    <input type="number" name="precio_base" id="precio_base" min="0" step="0.01" required 
        value="{{ old('precio_base', $especialidad->precio_base) }}">
</div>
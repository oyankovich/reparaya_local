{{-- Formulario para crear o editar comunidades. --}}

<div class="form-group">
    <label for="nombre">Nombre de la comunidad</label>
    <input type="text" name="nombre" id="nombre" maxlength="150" required 
        value="{{ old('nombre', $comunidad->nombre) }}">
</div>

<div class="form-group">
    <label for="direccion">Dirección</label>
    <input type="text" name="direccion" id="direccion" maxlength="255" required 
        value="{{ old('direccion', $comunidad->direccion) }}">
</div>

<div class="form-group">
    <label for="zona_id">Zona</label>
    <select name="zona_id" id="zona_id" required>
        <option value="">-- Elige zona --</option>
        @foreach($zonas as $zona)
            <option value="{{ $zona->id }}" @selected(old('zona_id', $comunidad->zona_id) == $zona->id)>{{ $zona->nombre }}</option>
        @endforeach
    </select>        
</div>

<div class="form-group">
    <label for="empresa_gestora_id">Empresa gestora</label>
    <select name="empresa_gestora_id" id="empresa_gestora_id" required>
        <option value="">-- Elige la gestora --</option>
        @foreach($gestoras as $gestora)
            <option value="{{ $gestora->id }}" @selected(old('empresa_gestora_id', $comunidad->empresa_gestora_id) == $gestora->id)>
                {{ $gestora->nombre_empresa }}
            </option>
        @endforeach
    </select>        
</div>

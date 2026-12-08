@if($incidencia->exists)
    <p><strong>Cliente:</strong>
        {{ $incidencia->comunidad ? 'Comunidad ' . $incidencia->comunidad->nombre : ($incidencia->cliente->nombre ?? '-') }}
    </p>
@else   
    <div class="form-group">
        <label for="cliente_id">Cliente</label>
        <select id="cliente_id" name="cliente_id" required>
            <option value="">-- Elige el cliente --</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>
                    {{ $cliente->nombre }} ({{ $cliente->email }})
                </option>
            @endforeach
        </select>
    </div>
@endif

<div class="form-group">
    <label for="especialidad_id">Servicio</label>
    <select id="especialidad_id" name="especialidad_id" required>
        <option value="">-- Elige el servicio --</option>
        @foreach($especialidades as $especialidad)
            <option value="{{ $especialidad->id  }}"
                @selected(old('especialidad_id', $incidencia->especialidad_id) == $especialidad->id)>
                {{ $especialidad->nombre_especialidad }}
            </option>
        @endforeach
    </select>
    @if($incidencia->tecnico)
        <small>Si cambias el servicio, se quitará a {{ $incidencia->tecnico->nombre_completo }} y el aviso volverá a Pendiente.</small>
    @endif
</div>

<div class="form-group">
    <label for="zona_id">Zona</label>
    <select id="zona_id" name="zona_id" required>
        <option value="">-- Elige la zona --</option>
        @foreach($zonas as $zona)
            <option value="{{ $zona->id }}" @selected(old('zona_id', $incidencia->zona_id) == $zona->id)>
                {{ $zona->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="direccion">Dirección</label>
    <input type="text" id="direccion" name="direccion" maxlength="255" required value="{{ old('direccion', $incidencia->direccion) }}">
</div>

<div class="form-group">
    <label for="tipo_urgencia">Urgencia</label>
    <select id="tipo_urgencia" name="tipo_urgencia" required>
        @foreach(['Estándar', 'Urgente'] as $urgencia)
            <option value="{{ $urgencia }}" @selected(old('tipo_urgencia', $incidencia->tipo_urgencia) === $urgencia)>{{ $urgencia }}</option>
        @endforeach
    </select>
    <small>Los avisos Estándar necesitan al menos 48 horas de antelación.</small>
</div>

<div class="form-group">
    <label for="fecha_servicio">Fecha y hora del servicio</label>
    <input type="datetime-local" id="fecha_servicio" name="fecha_servicio" required value="{{ old('fecha_servicio', $incidencia->fecha_servicio?->format('Y-m-d\TH:i')) }}">
</div>

<div class="form-group">
    <label for="descripcion">Descripción de la avería</label>
    <textarea id="descripcion" name="descripcion" rows="4" required>{{ old('descripcion', $incidencia->descripcion) }}</textarea>
</div>
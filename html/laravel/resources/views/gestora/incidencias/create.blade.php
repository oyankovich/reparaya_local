@extends('layouts.app')

@section('title', 'Nueva incidencia - ReparaYa')

@section('content')
    <h1>Nueva incidencia</h1>
    <p>Las incidencias <strong>estándar</strong> se tienen que pedir con al menos 48 horas de antelación. Si no puede esperar, elige <strong>urgente</strong>.</p>

    <form method="POST" action="{{ route('gestora.incidencias.store') }}">
        @csrf

        <div class="form-group">
            <label for="comunidad_id">Comunidad</label>
            <select name="comunidad_id" id="comunidad_id" required>
                <option value="">-- Elige una comunidad --</option>
                @foreach($comunidades as $comunidad)
                    <option value="{{ $comunidad->id }}" @selected(old('comunidad_id') == $comunidad->id)>
                        {{ $comunidad->nombre }} ({{ $comunidad->direccion }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="vecino_nombre">Nombre del vecino</label>
            <input type="text" name="vecino_nombre" id="vecino_nombre" value="{{ old('vecino_nombre') }}" required>
        </div>

        <div class="form-group">
            <label for="vecino_piso">Piso y puerta (opcional)</label>
            <input type="text" name="vecino_piso" id="vecino_piso" value="{{ old('vecino_piso') }}" placeholder="Ej: 3º 2ª">
        </div>

        <div class="form-group">
            <label for="vecino_telefono">Teléfono de contacto</label>
            <input type="text" name="vecino_telefono" id="vecino_telefono" value="{{ old('vecino_telefono') }}" required>
        </div>

        <div class="form-group">
            <label for="especialidad_id">Tipo de servicio</label>
            <select name="especialidad_id" id="especialidad_id" required>
                <option value="">-- Elige un servicio --</option>
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" @selected(old('especialidad_id') == $especialidad->id)>
                        {{ $especialidad->nombre_especialidad }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tipo_urgencia">Urgencia</label>
            <select name="tipo_urgencia" id="tipo_urgencia" required>
                <option value="Estándar" @selected(old('tipo_urgencia') === 'Estándar')>Estándar (mínimo 48 horas)</option>
                <option value="Urgente" @selected(old('tipo_urgencia') === 'Urgente')>Urgente</option>
            </select>
        </div>

        <div class="form-group">
            <label for="fecha_servicio">Fecha y hora de la cita</label>
            <input type="datetime-local" name="fecha_servicio" id="fecha_servicio" value="{{ old('fecha_servicio') }}" required>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción de la avería</label>
            <textarea name="descripcion" id="descripcion" rows="4" required>{{ old('descripcion') }}</textarea>
        </div>

        <button type="submit" class="btn">Crear incidencia</button>
        <a class="btn btn-secondary" href="{{ route('gestora.incidencias.index') }}">Cancelar</a>
    </form>
@endsection
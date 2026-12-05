@extends('layouts.app')
@section('title', 'Incidencias - ReparaYa')
@section('content')
    <h2>Incidencias</h2>

    <p><a href="{{ route('admin.incidencias.create') }}" class="btn">+ Nuevo aviso</a></p>

    <form action="{{ route('admin.incidencias.index') }}" method="GET"
            style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap; margin-bottom:10px;">
        <div class="form-group" style="margin:0; width:180px;">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos</option>
                @foreach($estados as $estado)
                    <option value="{{ $estado  }}" @selected(request('estado') === $estado)>{{ $estado  }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin:0; width:200px;">
            <label for="especialidad_id">Servicio</label>
            <select id="especialidad_id" name="especialidad_id">
                <option value="">Todos</option>
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id  }}" @selected(request('especialidad_id') == $especialidad->id)>
                        {{ $especialidad->nombre_especialidad }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin:0; width:170px;">
            <label for="fecha">Fecha del servicio</label>
            <input type="date" id="fecha" name="fecha" value="{{ request('fecha') }}">
        </div>

        <button type="submit" class="btn">Filtrar</button>
        <a href="{{ route('admin.incidencias.index') }}" class="btn btn-secondary">Quitar filtros</a>
    </form>

    <p>{{ $incidencias->count() }} incidencia(s)</p>

    <table>
        <thead>
            <tr>
                <th>Localizador</th>
                <th>Fecha servicio</th>
                <th>Cliente</th>
                <th>Servicio</th>
                <th>Zona</th>
                <th>Urgencia</th>
                <th>Estado</th>
                <th>Técnico</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($incidencias as $incidencia)
                <tr>
                    <td>{{ $incidencia->localizador }}</td>
                    <td>{{ $incidencia->fecha_servicio->format('d/m/Y H:i') }}</td>
                    <td>{{ $incidencia->comunidad->nombre ?? $incidencia->cliente->nombre ?? '-' }}</td>
                    <td>{{ $incidencia->especialidad->nombre_especialidad }}</td>
                    <td>{{ $incidencia->zona->nombre ?? '-' }}</td>
                    <td>{{ $incidencia->tipo_urgencia }}</td>
                    <td><strong>{{ $incidencia->estado }}</strong></td>
                    <td>{{ $incidencia->tecnico->nombre_completo ?? 'Sin asignar' }}</td>
                    <td><a href="{{ route('admin.incidencias.show', $incidencia) }}" class="btn btn-secondary">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="9">No hay incidencias con estos filtros</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top:20px"><a href="{{ route('admin.dashboard') }}">Volver al panel</a></p>
@endsection
@extends('layouts.app')
@section('title', 'Incidencia ' . $incidencia->localizador . ' - ReparaYa')
@section('content')
    <h2>Incidencia {{ $incidencia->localizador }}</h2>

    <table>
        <tr><th style="width:220px">Estado</th><td><strong>{{ $incidencia->estado }}</strong></td></tr>
        <tr>
            <th>Cliente</th>
            <td>
                @if($incidencia->comunidad)
                    Comunidad: {{ $incidencia->comunidad->nombre }}
                    ({{ $incidencia->comunidad->empresaGestora->nombre_empresa ?? 'sin gestora' }})
                @else  
                    {{ $incidencia->cliente->nombre ?? '-' }} · {{ $incidencia->cliente->telefono ?? 'sin teléfono' }}
                @endif
            </td>
        </tr>
        <tr>
            <th>Servicio</th>
            <td>{{ $incidencia->especialidad->nombre_especialidad }} ({{ number_format($incidencia->especialidad->precio_base, 2, ',', '.') }} €)</td>
        </tr>
        <tr><th>Zona</th><td>{{ $incidencia->zona->nombre ?? '-' }}</td></tr>
        <tr><th>Dirección</th><td>{{ $incidencia->direccion }}</td></tr>
        <tr><th>Fecha del servicio</th><td>{{ $incidencia->fecha_servicio->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Urgencia</th><td>{{ $incidencia->tipo_urgencia }}</td></tr>
        <tr><th>Técnico</th><td>{{ $incidencia->tecnico->nombre_completo ?? 'Sin asignar' }}</td></tr>
        <tr><th>Descripción</th><td>{!! nl2br(e($incidencia->descripcion)) !!}</td></tr>
    </table>

    {{-- Asignar y cancelar solo mientras el trabajo no ha empezado --}}
    @if($modificable)
        <p style="margin-top:15px"><a href="{{ route('admin.incidencias.edit', $incidencia) }}" class="btn">Modificar aviso</a></p>

        <div style="display:flex; gap:20px; flex-wrap:wrap; margin-top:25px">
            <div style="flex:1; min-width:300px; padding:15px; border:1px solid #cbd5e1; border-radius:6px;">
                <h3 style="margin-top:0">{{ $incidencia->tecnico ? 'Reasignar técnico' : 'Asignar técnico' }}</h3>

                @if($tecnicos->isEmpty())
                    <p>No hay técnicos de {{ $incidencia->especialidad->nombre_especialidad }}.
                        <a href="{{ route('admin.tecnicos.create') }}">Da de alta uno</a>
                    </p>
                @else   
                    <form action="{{ route('admin.incidencias.asignar', $incidencia) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <label for="tecnico_id">Técnico de {{ $incidencia->especialidad->nombre_especialidad }}</label>
                            <select id="tecnico_id" name="tecnico_id" required>
                                <option value="">-- Elige un técnico --</option>
                                @foreach($tecnicos as $tecnico)
                                    <option value="{{ $tecnico->id }}" @selected($incidencia->tecnico_id == $tecnico->id)>
                                        {{ $tecnico->nombre_completo }} ({{ $tecnico->incidencias_activas_count }} trabajos activos)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn">Asignar</button>
                    </form>
                @endif
            </div>

            <div style="flex:1; min-width:300px; padding:15px; border:1px solid #fca5a5; border-radius:6px;">
                <h3 style="margin-top:0">Cancelar incidencia</h3>
                <form action="{{ route('admin.incidencias.cancelar', $incidencia) }}" method="POST" onsubmit="return confirm('¿Cancelar la incidencia {{ $incidencia->localizador }}?')">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <label for="motivo">Motivo (opcional)</label>
                        <input type="text" id="motivo" name="motivo" maxlength="255">
                    </div>
                    <button type="submit" class="btn btn-danger">Cancelar incidencia</button>
                </form>
            </div>
        </div>
    @endif

    <h3 style="margin-top:30px">Historial de estados</h3>
    <table>
        <thead>
            <tr><th>Fecha</th><th>De</th><th>A</th><th>Usuario</th><th>Observaciones</th></tr>
        </thead>
        <tbody>
            @forelse($historial as $cambio)
                <tr>
                    <td>{{ $cambio->fecha_cambio->format('d/m/Y H:i') }}</td>
                    <td>{{ $cambio->estado_anterior ?? 'Creación' }}</td>
                    <td><strong>{{ $cambio->estado_nuevo }}</strong></td>
                    <td>{{ $cambio->usuario->nombre ?? '-'  }}</td>
                    <td>{{ $cambio->observaciones ?? '-'  }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Sin cambios registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top:20px"><a href="{{ route('admin.incidencias.index') }}"> Volver al listado</a></p>
@endsection
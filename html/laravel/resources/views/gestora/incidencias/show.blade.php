@extends('layouts.app')

@section('title', 'Incidencia ' . $incidencia->localizador . ' - ReparaYa')

@section('content')
    <h1>Incidencia {{ $incidencia->localizador }}</h1>

    <table>
        <tr><th>Estado</th><td>{{ $incidencia->estado }}</td></tr>
        <tr><th>Comunidad</th><td>{{ $incidencia->comunidad->nombre }}</td></tr>
        <tr><th>Dirección</th><td>{{ $incidencia->direccion }}</td></tr>
        <tr><th>Zona</th><td>{{ $incidencia->comunidad->zona->nombre }}</td></tr>
        <tr><th>Servicio</th><td>{{ $incidencia->especialidad->nombre_especialidad }}</td></tr>
        <tr><th>Urgencia</th><td>{{ $incidencia->tipo_urgencia }}</td></tr>
        <tr><th>Fecha de la cita</th><td>{{ $incidencia->fecha_servicio->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Técnico</th><td>{{ $incidencia->tecnico->nombre_completo ?? 'Sin asignar' }}</td></tr>
        <tr><th>Descripción</th><td>{!! nl2br(e($incidencia->descripcion)) !!}</td></tr>
        @if($incidencia->comision)
            <tr><th>Comisión generada</th><td>{{ number_format($incidencia->comision->importe_comision, 2, ',', '.') }} €</td></tr>
        @endif
    </table>

    @if(in_array($incidencia->estado, ['Pendiente', 'Asignada']))
        <form method="POST" action="{{ route('gestora.incidencias.cancelar', $incidencia) }}" style="margin-top: 20px;"
              onsubmit="return confirm('¿Seguro que quieres cancelar esta incidencia?');">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-danger">Cancelar incidencia</button>
        </form>
    @endif

    <h2 style="margin-top: 30px;">Historial de estados</h2>
    <table>
        <tr>
            <th>Fecha y hora</th>
            <th>Estado anterior</th>
            <th>Estado nuevo</th>
            <th>Usuario</th>
            <th>Observaciones</th>
        </tr>
        @foreach($historial as $cambio)
            <tr>
                <td>{{ $cambio->fecha_cambio->format('d/m/Y H:i') }}</td>
                <td>{{ $cambio->estado_anterior ?? '-' }}</td>
                <td>{{ $cambio->estado_nuevo }}</td>
                <td>{{ $cambio->usuario->nombre }}</td>
                <td>{{ $cambio->observaciones }}</td>
            </tr>
        @endforeach
    </table>

    <p style="margin-top: 25px;">
        <a class="btn btn-secondary" href="{{ route('gestora.incidencias.index') }}">Volver al listado</a>
    </p>
@endsection
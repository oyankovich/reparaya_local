@extends('layouts.app')

@section('title', 'Incidencias de mis comunidades - ReparaYa')

@section('content')
    <h1>Incidencias de mis comunidades</h1>

    <p>
        <a class="btn" href="{{ route('gestora.incidencias.create') }}">Nueva incidencia</a>
        <a class="btn btn-secondary" href="{{ route('gestora.dashboard') }}">Volver al panel</a>
    </p>

    <table>
        <tr>
            <th>Código</th>
            <th>Comunidad</th>
            <th>Servicio</th>
            <th>Urgencia</th>
            <th>Fecha de la cita</th>
            <th>Técnico</th>
            <th>Estado</th>
            <th></th>
        </tr>

        @forelse($incidencias as $incidencia)
            <tr>
                <td>{{ $incidencia->localizador }}</td>
                <td>{{ $incidencia->comunidad->nombre }}</td>
                <td>{{ $incidencia->especialidad->nombre_especialidad }}</td>
                <td>{{ $incidencia->tipo_urgencia }}</td>
                <td>{{ $incidencia->fecha_servicio->format('d/m/Y H:i') }}</td>
                <td>{{ $incidencia->tecnico->nombre_completo ?? 'Sin asignar' }}</td>
                <td>{{ $incidencia->estado }}</td>
                <td><a href="{{ route('gestora.incidencias.show', $incidencia) }}">Ver</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Todavía no hay incidencias en tus comunidades.</td>
            </tr>
        @endforelse
    </table>
@endsection
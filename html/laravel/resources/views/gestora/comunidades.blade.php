@extends('layouts.app')

@section('title', 'Mis comunidades - ReparaYa')

@section('content')
    <h1>Mis comunidades</h1>

    <table>
        <tr>
            <th>Comunidad</th>
            <th>Dirección</th>
            <th>Zona</th>
            <th>Incidencias</th>
        </tr>

        @forelse($comunidades as $comunidad)
            <tr>
                <td>{{ $comunidad->nombre }}</td>
                <td>{{ $comunidad->direccion }}</td>
                <td>{{ $comunidad->zona->nombre }}</td>
                <td>{{ $comunidad->incidencias_count }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No tienes comunidades asignadas.</td>
            </tr>
        @endforelse
    </table>

    <p style="margin-top: 25px;">
        <a class="btn btn-secondary" href="{{ route('gestora.dashboard') }}">Volver al panel</a>
    </p>
@endsection
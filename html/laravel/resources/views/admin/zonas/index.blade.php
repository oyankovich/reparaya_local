@extends('layouts.app')
@section('title', 'Zonas - ReparaYa')
@section('content')
    <h2>Zonas</h2>

    <a href="{{ route('admin.zonas.create') }}" class="btn">+ Nueva zona</a>

    <table>
        <thead>
            <tr><th>Zona</th><th>Comunidades</th><th>Incidencias</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            @forelse($zonas as $zona)
                <tr>
                    <td>{{ $zona->nombre }}</td>
                    <td>{{ $zona->comunidades_count }}</td>
                    <td>{{ $zona->incidencias_count }}</td>
                    <td>
                        <a href="{{ route('admin.zonas.edit', $zona) }}" class="btn btn-secondary">Editar</a>
                        <form action="{{ route('admin.zonas.destroy', $zona) }}" method="POST" style="display: inline" onsubmit="return confirm('Eliminar la zona {{ $zona->nombre }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No hay zonas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 20px"><a href="{{ route('admin.dashboard') }}"> Volver al panel</a></p>
@endsection

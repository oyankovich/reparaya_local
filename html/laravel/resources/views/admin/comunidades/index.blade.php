@extends('layouts.app')
@section('title', 'Comunidades - ReparaYa')
@section('content')
    <h2>Comunidades</h2>

    <a href="{{ route('admin.comunidades.create') }}" class="btn">+ Nueva comunidad</a>

    <table>
        <thead>
            <tr><th>Comunidad</th><th>Dirección</th><th>Zona</th><th>Empresa gestora</th><th>Incidencias</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            @forelse($comunidades as $comunidad)
                <tr>
                    <td>{{ $comunidad->nombre }}</td>
                    <td>{{ $comunidad->direccion }}</td>
                    <td>{{ $comunidad->zona->nombre }}</td>
                    <td>{{ $comunidad->empresaGestora->nombre_empresa }}</td>
                    <td>{{ $comunidad->incidencias_count }}</td>
                    <td>
                        <a href="{{ route('admin.comunidades.edit', $comunidad) }}" class="btn btn-secondary">Editar</a>
                        <form action="{{ route('admin.comunidades.destroy', $comunidad) }}" method="POST" style="display: inline" onsubmit="return confirm('Eliminar la comunidad {{ $comunidad->nombre }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No hay comunidades registradas.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 20px"><a href="{{ route('admin.dashboard') }}"> Volver al panel</a></p>
@endsection
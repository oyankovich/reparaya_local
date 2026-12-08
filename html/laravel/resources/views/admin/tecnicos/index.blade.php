@extends('layouts.app')
@section('title', 'Técnicos - ReparaYa')
@section('content')
    <h2>Técnicos</h2>

    <a href="{{ route('admin.tecnicos.create') }}" class="btn">+ Nuevo Técnico</a>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Incidencias activas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tecnicos as $tecnico)
                <tr>
                    <td>{{ $tecnico->nombre_completo }}</td>
                    <td>{{ $tecnico->especialidad->nombre_especialidad }}</td>
                    <td>{{ $tecnico->usuario->email }}</td>
                    <td>{{ $tecnico->usuario->telefono ?? '-' }}</td>
                    <td>{{ $tecnico->disponible ? 'Disponible' : 'Ocupado' }}</td>
                    <td>{{ $tecnico->incidencias_activas_count }}</td>
                    <td>
                        <a href="{{ route('admin.tecnicos.edit', $tecnico) }}" class="btn btn-secondary">Editar</a>
                        <form action="{{ route('admin.tecnicos.destroy', $tecnico) }}" method="POST" 
                            style="display:inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este técnico?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No hay técnicos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 20px;">
        <a href="{{ route('admin.dashboard') }}">Volver al panel</a>
    </p>
@endsection
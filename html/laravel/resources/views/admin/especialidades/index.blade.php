@extends('layouts.app')
@section('title', 'Tipo de servicio - ReparaYa')
@section('content')
    <h2>Tipos de servicio y precios base</h2>

    <a href="{{ route('admin.especialidades.create') }}" class="btn">+ Nuevo tipo de servicio</a>

    <table>
        <thead>
            <tr>
                <th>Servicio</th>
                <th>Precio base</th>
                <th>Técnicos</th>
                <th>Incidencias</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            {{-- @forelse es un bucle que recorre la colección de especialidades
             y genera una fila por cada especialidad. Si la colección está vacía, se ejecuta el bloque @empty --}}
            @forelse($especialidades as $especialidad)
                <tr>
                    <td>{{ $especialidad->nombre_especialidad }}</td>
                    <td>{{ number_format($especialidad->precio_base, 2, ',', '.') }} €</td>
                    {{-- Atributos creados por withCount() en el controlador --}}
                    <td>{{ $especialidad->tecnicos_count }}</td>
                    <td>{{ $especialidad->incidencias_count }}</td>
                    <td>
                        <a href="{{ route('admin.especialidades.edit', $especialidad) }}" class="btn btn-secondary">Editar</a>
                        <form action="{{ route('admin.especialidades.destroy', $especialidad) }}" method="POST"
                              style="display:inline" onsubmit="return confirm('¿Eliminar este tipo de servicio?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay tipos de servicio registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 20px;"><a href="{{ route('admin.dashboard') }}">Volver al panel de administración</a></p>
@endsection
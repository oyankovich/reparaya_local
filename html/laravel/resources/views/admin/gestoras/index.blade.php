@extends('layouts.app')
@section('title', 'Empresas gestoras - ReparaYa')
@section('content')
    <h2>Empresas gestoras</h2>

    <a href="{{ route('admin.gestoras.create') }}" class="btn">+ Nueva gestora</a>

    <table>
        <thead>
            <tr><th>Empresa</th><th>CIF</th><th>Email de acceso</th><th>Teléfono</th><th>% comisión</th><th>Comunidades</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            @forelse($gestoras as $gestora)
                <tr>
                    <td>{{ $gestora->nombre_empresa }}</td>
                    <td>{{ $gestora->cif }}</td>
                    <td>{{ $gestora->usuario->email }}</td>
                    <td>{{ $gestora->telefono ?? '-' }}</td>
                    <td>{{ number_format($gestora->porcentaje_comision, 2, ',', '.') }} %</td>
                    <td>{{ $gestora->comunidades_count }}</td>
                    <td>
                        <a href="{{ route('admin.gestoras.edit', $gestora) }}" class="btn btn-secondary">Editar</a>
                        <form action="{{ route('admin.gestoras.destroy', $gestora) }}" method="POST" style="display: inline" onsubmit="return confirm('Eliminar la gestora {{ $gestora->nombre_empresa }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No hay empresas gestoras registradas.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 20px"><a href="{{ route('admin.dashboard') }}"> Volver al panel</a></p>
@endsection
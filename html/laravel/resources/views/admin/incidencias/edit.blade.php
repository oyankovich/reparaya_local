@extends('layouts.app')
@section('title', 'Modificar aviso ' . $incidencia->localizador . ' - ReparaYa')
@section('content')
    <h2>Modificar aviso {{ $incidencia->localizador }}</h2>
    <p>Estado actual: <strong>{{ $incidencia->estado }}</strong></p>

    <form action="{{ route('admin.incidencias.update', $incidencia) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')
        @include('admin.incidencias._form')
        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('admin.incidencias.show', $incidencia) }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
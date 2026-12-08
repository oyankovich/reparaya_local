@extends('layouts.app')
@section('title', 'Editar tipo de servicio - ReparaYa')
@section('content')
    <h2>Editar: {{ $especialidad->nombre_especialidad }}</h2>

    <form action="{{ route('admin.especialidades.update', $especialidad->id) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')
        @include('admin.especialidades._form')
        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.especialidades.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
@extends('layouts.app')
@section('title', 'Editar comunidad - ReparaYa')
@section('content')
    <h2>Editar comunidad: {{ $comunidad->nombre }}</h2>

    <form action="{{ route('admin.comunidades.update', $comunidad) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')
        @include('admin.comunidades._form')
        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('admin.comunidades.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
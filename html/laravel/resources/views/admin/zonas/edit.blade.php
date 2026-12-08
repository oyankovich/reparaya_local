@extends('layouts.app')
@section('title', 'Editar zona - ReparaYa')
@section('content')
    <h2>Editar zona: {{ $zona->nombre }}</h2>

    <form action="{{ route('admin.zonas.update', $zona) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')
        @include('admin.zonas._form')
        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('admin.zonas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
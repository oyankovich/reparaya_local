@extends('layouts.app')
@section('title', 'Nuevo tipo de servicio - ReparaYa')
@section('content')
    <h2>Nuevo tipo de servicio</h2>

    <form action="{{ route('admin.especialidades.store') }}" method="POST" style="max-width: 500px;">
        @csrf {{-- Este es el token contra ataques CSRF, es obligatorio en formularios POST en Laravel --}}
        @include('admin.especialidades._form')
        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.especialidades.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
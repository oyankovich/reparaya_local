@extends('layouts.app')
@section('title', 'Editar técnico - ReparaYa')
@section('content')
    <h2>Editar: {{ $tecnico->nombre_completo }}</h2>

    <form action="{{ route('admin.tecnicos.update', $tecnico) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')
        @include('admin.tecnicos._form')
        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('admin.tecnicos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
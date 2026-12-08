@extends('layouts.app')
@section('title', 'Editar gestora - ReparaYa')
@section('content')
    <h2>Editar: {{ $gestora->nombre_empresa }}</h2>

    <form action="{{ route('admin.gestoras.update', $gestora) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')
        @include('admin.gestoras._form')
        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('admin.gestoras.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
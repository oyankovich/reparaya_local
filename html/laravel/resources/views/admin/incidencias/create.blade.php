@extends('layouts.app')
@section('title', 'Nuevo aviso - ReparaYa')
@section('content')
    <h2>Nuevo aviso</h2>
    <p>El aviso se crea en estado Pendiente a nombre del cliente elegido</p>

    <form action="{{ route('admin.incidencias.store') }}" method="POST" style="max-width: 500px;">
        @csrf
        @include('admin.incidencias._form')
        <button type="submit" class="btn">Crear aviso</button>
        <a href="{{ route('admin.incidencias.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection

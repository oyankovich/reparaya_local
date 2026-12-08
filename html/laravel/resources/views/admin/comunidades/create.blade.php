@extends('layouts.app')
@section('title', 'Nueva comunidad - ReparaYa')
@section('content')
    <h2>Nueva comunidad</h2>

    <form action="{{ route('admin.comunidades.store') }}" method="POST" style="max-width: 500px;">
        @csrf
        @include('admin.comunidades._form')
        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.comunidades.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
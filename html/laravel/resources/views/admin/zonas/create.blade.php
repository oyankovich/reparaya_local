@extends('layouts.app')
@section('title', 'Nueva zona - ReparaYa')
@section('content')
    <h2>Nueva zona</h2>

    <form action="{{ route('admin.zonas.store') }}" method="POST" style="max-width: 500px;">
        @csrf
        @include('admin.zonas._form')
        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.zonas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
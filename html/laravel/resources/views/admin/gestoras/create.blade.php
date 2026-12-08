@extends('layouts.app')
@section('title', 'Nueva gestora - ReparaYa')
@section('content')
    <h2>Nueva empresa gestora</h2>

    <form action="{{ route('admin.gestoras.store') }}" method="POST" style="max-width: 500px;">
        @csrf
        @include('admin.gestoras._form')
        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.gestoras.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
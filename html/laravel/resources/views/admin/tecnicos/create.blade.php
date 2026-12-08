@extends('layouts.app')
@section('title', 'Nuevo Técnico - ReparaYa')
@section('content')
    <h2>Nuevo Técnico</h2>
    <form action="{{ route('admin.tecnicos.store') }}" method="POST" style="max-width: 500px;">
        @csrf
        @include('admin.tecnicos._form')
        <button type="submit" class="btn">Dar de alta</button>
        <a href="{{ route('admin.tecnicos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
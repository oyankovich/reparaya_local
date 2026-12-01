@extends('layouts.app')
@section('title', 'Panel de administración - ReparaYa')
@section('content')
    <h2>Panel de administración</h2>
    <p>¡Hola, {{ Auth::user()->nombre }}! Bienvenido al panel de administración de ReparaYa.</p>

    <ul>
        <li><a href="{{ route('admin.especialidades.index') }}">Tipos de servicios y precios base</a></li>
    </ul>
@endsection
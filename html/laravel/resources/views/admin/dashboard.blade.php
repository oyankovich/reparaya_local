@extends('layouts.app')
@section('title', 'Panel de administración - ReparaYa')
@section('content')
    <h2>Panel de administración</h2>
    <p>Hola, {{ Auth::user()->nombre }}. Elige una sección:</p>

    <ul>
        <li><a href="{{ route('admin.tecnicos.index') }}">Gestionar técnicos</a></li>
        <li><a href="{{ route('admin.especialidades.index') }}">Gestionar servicios</a></li>
        <li><a href="{{ route('admin.incidencias.index') }}">Incidencias</a></li>
        <li><a href="{{ route('admin.calendario') }}">Calendario</a></li>
        <li><a href="{{ route('admin.zonas.index') }}">Zonas</a></li>
        <li><a href="{{ route('admin.comunidades.index') }}">Comunidades</a></li>
        <li><a href="{{ route('admin.gestoras.index') }}">Empresas gestoras</a></li>
        <li><a href="{{ route('admin.liquidaciones.index') }}">Liquidaciones</a></li>
    </ul>
@endsection
@extends('layouts.app')

@section('title', 'Panel de la gestora - ReparaYa')

@section('content')
    <h1>{{ $empresa->nombre_empresa }}</h1>
    <p>Comisión acordada: <strong>{{ number_format($empresa->porcentaje_comision, 2, ',', '.') }} %</strong></p>

    <table>
        <tr>
            <th>Comunidades</th>
            <th>Incidencias tramitadas</th>
            <th>Comisiones generadas</th>
        </tr>
        <tr>
            <td>{{ $totalComunidades }}</td>
            <td>{{ $totalIncidencias }}</td>
            <td>{{ number_format($totalComisiones, 2, ',', '.') }} €</td>
        </tr>
    </table>

    <p style="margin-top: 25px;">
        <a class="btn" href="{{ route('gestora.comunidades') }}">Mis comunidades</a>
        <a class="btn" href="{{ route('gestora.incidencias.index') }}">Incidencias</a>
        <a class="btn" href="{{ route('gestora.liquidaciones') }}">Liquidaciones</a>
    </p>
@endsection
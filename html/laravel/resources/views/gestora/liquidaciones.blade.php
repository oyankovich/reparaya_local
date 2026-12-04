@extends('layouts.app')

@section('title', 'Liquidaciones - ReparaYa')

@section('content')
    <h1>Liquidaciones</h1>
    <p>Servicios finalizados de tus comunidades que han generado comisión.</p>

    @forelse($porMes as $mes => $comisiones)
        <h2 style="margin-top: 30px;">{{ \Carbon\Carbon::createFromFormat('Y-m', $mes)->locale('es')->translatedFormat('F Y') }}</h2>

        <table>
            <tr>
                <th>Fecha de finalización</th>
                <th>Código</th>
                <th>Comunidad</th>
                <th>Tipo de servicio</th>
                <th>Precio base</th>
                <th>% aplicado</th>
                <th>Comisión</th>
            </tr>

            @foreach($comisiones as $comision)
                <tr>
                    <td>{{ $comision->fecha_generacion->format('d/m/Y H:i') }}</td>
                    <td>{{ $comision->incidencia->localizador }}</td>
                    <td>{{ $comision->incidencia->comunidad->nombre ?? '-' }}</td>
                    <td>{{ $comision->incidencia->especialidad->nombre_especialidad }}</td>
                    <td>{{ number_format($comision->precio_base_aplicado, 2, ',', '.') }} €</td>
                    <td>{{ number_format($comision->porcentaje_aplicado, 2, ',', '.') }} %</td>
                    <td>{{ number_format($comision->importe_comision, 2, ',', '.') }} €</td>
                </tr>
            @endforeach

            <tr>
                <th colspan="6" style="text-align: right;">Total del mes</th>
                <th>{{ number_format($comisiones->sum('importe_comision'), 2, ',', '.') }} €</th>
            </tr>
        </table>
    @empty
        <p>Todavía no hay servicios finalizados con comisión.</p>
    @endforelse

    @if($porMes->isNotEmpty())
        <p style="margin-top: 25px;"><strong>Total acumulado: {{ number_format($totalGeneral, 2, ',', '.') }} €</strong></p>
    @endif

    <p style="margin-top: 25px;">
        <a class="btn btn-secondary" href="{{ route('gestora.dashboard') }}">Volver al panel</a>
    </p>
@endsection
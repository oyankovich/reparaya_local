@extends('layouts.app')

@section('title', 'Liquidaciones - ReparaYa')

@section('content')
    <h1>Liquidaciones de gestoras</h1>
    <p>Servicios finalizados de cada empresa gestora que han generado comisión, agrupados por mes.</p>

    {{-- Selector de gestora: va por GET para que se vea en la URL qué gestora estamos mirando --}}
    <form method="GET" action="{{ route('admin.liquidaciones.index') }}">
        <div class="form-group">
            <label for="gestora">Empresa gestora</label>
            <select name="gestora" id="gestora">
                @foreach($gestoras as $g)
                    <option value="{{ $g->id }}" @selected($gestora && $gestora->id == $g->id)>{{ $g->nombre_empresa }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn">Ver</button>
    </form>

    @if(!$gestora)
        <p>No hay empresas gestoras registradas.</p>
    @else
        <h2 style="margin-top: 30px;">{{ $gestora->nombre_empresa }}</h2>

        @forelse($porMes as $mes => $comisiones)
            <h3 style="margin-top: 30px;">{{ \Carbon\Carbon::createFromFormat('Y-m', $mes)->locale('es')->translatedFormat('F Y') }}</h3>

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
            <p>Esta gestora todavía no tiene servicios finalizados con comisión.</p>
        @endforelse

        @if($porMes->isNotEmpty())
            <p style="margin-top: 25px;"><strong>Total a liquidar: {{ number_format($totalGeneral, 2, ',', '.') }} €</strong></p>
        @endif
    @endif

    <p style="margin-top: 25px;">
        <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Volver al panel</a>
    </p>
@endsection
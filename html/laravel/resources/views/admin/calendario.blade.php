@extends('layouts.app')
@section('title', 'Calendario - ReparaYa')
@section('content')
    <h2>Calendario de incidencias</h2>

    <form action="{{ route('admin.calendario') }}" method="GET" style="display:flex; gap:10px; align-items:flex-end; margin-bottom:15px;">
        <div class="form-group" style="margin:0; width:250px;">
            <label for="tecnico_id">Técnico</label>
            <select id="tecnico_id" name="tecnico_id">
                <option value="">Todos</option>
                @foreach($tecnicos as $tecnico)
                    <option value="{{ $tecnico->id }}" @selected(request('tecnico_id') == $tecnico->id)>
                        {{ $tecnico->nombre_completo }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn">Filtrar</button>
        <a href="{{ route('admin.calendario') }}" class="btn btn-secondary">Quitar filtro</a>
    </form>

    <div style="display:flex; flex-wrap:wrap; gap:16px; margin-bottom:15px; align-items:center;">
        <strong>Servicios:</strong>
        @foreach($especialidades as $especialidad)
            <span style="display:inline-flex; align-items:center; gap:6px;">
                <span style="width:12px; height:12px; border-radius:3px; background-color:{{ $especialidad->color }}; display:inline-block;"></span>
                {{ $especialidad->nombre_especialidad }}
            </span>
        @endforeach
    </div>

    <div id="calendario"></div>

    <p style="margin-top:20px"><a href="{{ route('admin.dashboard') }}">Volver al panel</a></p>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const calendario = new FullCalendar.Calendar(document.getElementById('calendario'), {
                initialView: 'dayGridMonth',
                locale: 'es',
                firstDay: 1,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', day: 'Día' },
                events: @json($eventos),
            });
            calendario.render();
        });
    </script>
@endsection
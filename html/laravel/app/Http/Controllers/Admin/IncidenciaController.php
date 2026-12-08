<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\IncidenciaRequest;
use App\Models\Especialidad;
use App\Models\HistorialEstado;
use App\Models\Incidencia;
use App\Models\Tecnico;
use App\Models\Usuario;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Panel de incidencias del administrador.
 * Cada cambio de estado queda en historial_estado
 */
class IncidenciaController extends Controller {

    private const ESTADOS = ['Pendiente', 'Asignada', 'En curso', 'Finalizada', 'Cancelada'];
    private const ESTADOS_MODIFICABLES = ['Pendiente', 'Asignada'];

    //GET /admin/incidencias?estado=...
    public function index(Request $request) {

        //Los filtros llegan por la URL a través de un formulario GET;
        //Si alguno no es válido, vuelve con el error
        $filtros = $request->validate([
            'estado' => ['nullable', Rule::in(self::ESTADOS)],
            'especialidad_id' => ['nullable', 'integer'],
            'fecha' => ['nullable', 'date'],
        ]);

        $incidencias =Incidencia::with(['cliente', 'especialidad', 'zona', 'tecnico', 'comunidad'])
            ->when($filtros['estado'] ?? null, fn ($consulta, $estado) => $consulta->where('estado', $estado))
            ->when($filtros['especialidad_id'] ?? null, fn ($consulta, $id) => $consulta->where('especialidad_id', $id))
            ->when($filtros['fecha'] ?? null, fn ($consulta, $fecha) => $consulta->whereDate('fecha_servicio', $fecha))
            ->orderByDesc('fecha_servicio')
            ->get();
        
        return view('admin.incidencias.index', [
            'incidencias' => $incidencias,
            'estados' => self::ESTADOS,
            'especialidades' => Especialidad::orderBy('nombre_especialidad')->get(),    
        ]);
    }

    //GET /admin/incidencias/{incidencia}
    public function show(Incidencia $incidencia) {

        $incidencia->load(['cliente', 'especialidad', 'zona', 'tecnico', 'comunidad.empresaGestora', 'comision']);

        $historial = $incidencia->historialEstados()
            ->with('usuario')
            ->orderBy('fecha_cambio')
            ->get();

        $tecnicos = Tecnico::where('especialidad_id', $incidencia->especialidad_id)
            ->withCount(['incidencias as incidencias_activas_count' => fn ($consulta) => $consulta->whereIn('estado', ['Asignada', 'En curso'])])
            ->orderBy('nombre_completo')
            ->get();

        return view('admin.incidencias.show', [
            'incidencia' => $incidencia,
            'historial' => $historial,
            'tecnicos' => $tecnicos,
            'modificable' => in_array($incidencia->estado, self::ESTADOS_MODIFICABLES)
        ]);
    }

    //GET /admin/calendario?tecnico_id=...
    //Calendario diario, semanal y mensual con FullCAlender
    //El Controlador prepara los "eventos" y las vistas se lo pasa a FullCalendar en JSON
    public function calendario(Request $request) {

        $filtros = $request->validate([
            'tecnico_id' => ['nullable', 'integer'],
        ]);

        //Las cancelaciones no se muestran
        $incidencias = Incidencia::with(['especialidad', 'tecnico'])
            ->where('estado', '!=', 'Cancelada')
            ->when($filtros['tecnico_id'] ?? null, fn ($consulta, $id) => $consulta->where('tecnico_id', $id))
            ->get();

        //Cada incidencia se convierte en un evento con el formato que espera FullCalendar
        $eventos = $incidencias->map(fn ($incidencia) => [
            'title' => $incidencia->localizador . ' · ' . $incidencia->especialidad->nombre_especialidad . ' · ' . ($incidencia->tecnico->nombre_completo ?? 'Sin asignar'),
            'start' => $incidencia->fecha_servicio->format('Y-m-d\TH:i'),
            'color' => $incidencia->tipo_urgencia === 'Urgente' ? '#dc3545' : '#0d6efd',
            'url' => route('admin.incidencias.show', $incidencia),
        ]);

        return view('admin.calendario', [
            'eventos' => $eventos,
            'tecnicos' => Tecnico::orderBy('nombre_completo')->get(),
        ]);
    }


    //GET /admin/incidencias/create
    public function create() {
        //Creamos un modelo vacio para que el _form funcione igual en el alta y en la edición
        return view('admin.incidencias.create', $this->datosFormulario() + ['incidencia' => new Incidencia()]);
    }

    //POST /admin/incidencias
    public function store(IncidenciaRequest $request) {

        $datos = $request->validated();
        $incidencia = DB::transaction(function () use ($datos) {
            do {
                $localizador = 'REP-' . strtoupper(str::random(8));
            } while (Incidencia::where('localizador', $localizador)->exists());

            $incidencia = Incidencia::create($datos + [
                'localizador' => $localizador,
                'estado' => 'Pendiente',
            ]);

            HistorialEstado::create([
                'incidencia_id' => $incidencia->id,
                'estado_anterior' => null,
                'estado_nuevo' => 'Pendiente',
                'usuario_id' => Auth::id(),
                'fecha_cambio' => now(),
                'observaciones' => 'Aviso creado por el administrador en nombre del cliente',
            ]);

            return $incidencia;
        });

        return redirect()->route('admin.incidencias.show', $incidencia)->with('success', "Aviso {$incidencia->localizador} creado en estado Pendiente.");
    }

    //GET /admin/incidencias/{incidencia}/edit
    public function edit(Incidencia $incidencia) {

        if (!in_array($incidencia->estado, self::ESTADOS_MODIFICABLES)) {
            return redirect()->route('admin.incidencias.show', $incidencia)->with('error', 'Solo se pueden modificar avisos en estado de Pendiente o Asignada');
        }

        return view('admin.incidencias.edit', $this->datosFormulario() + ['incidencia' => $incidencia]);
    }

    //PUT /admin/incidencias({incidencia}
    public function update(IncidenciaRequest $request, Incidencia $incidencia) {

        if (!in_array($incidencia->estado, self::ESTADOS_MODIFICABLES)) {
            return redirect()->route('admin.incidencias.show', $incidencia)->with('error', 'Solo se pueden modificar avisos en estado Pendiente o Asignada. ');
        }
        
        $incidencia->fill($request->validated());

        if (!$incidencia->isDirty()) {
            return redirect()->route('admin.incidencias.show', $incidencia)->with('success', 'No se ha cambiado ningún dato.');
        }

        //Si se cambia el servicio y tenía técnico, ese técnico ya no vale al ser de otra especialidad.
        $tecnicoQuitado = null;
        if ($incidencia->isDirty('especialidad_id') && $incidencia->tecnico_id) {
            $tecnicoQuitado = $incidencia->tecnico;
            $incidencia->tecnico_id = null;
            $incidencia->estado = 'Pendiente';
        }

        $nombres = [
            'especialidad_id' => 'servicio', 'zona_id' => 'zona', 'direccion' => 'dirección', 'descripcion' => 'descripción', 'fecha_servicio' => 'fecha del servicio', 'tipo_urgencia' => 'urgencia',
        ];
        $cambiados = collect(array_keys($incidencia->getDirty()))
            ->filter(fn ($campo) => isset($nombres[$campo]))
            ->map(fn ($campo) => $nombres[$campo])
            ->implode(', ');

        DB::transaction(function () use ($incidencia, $tecnicoQuitado, $cambiados) {

            $estadoAnterior = $incidencia->getOriginal('estado');
            $incidencia->save();
            $observaciones = "Datos modificados por el administrador: {$cambiados}.";
            if ($tecnicoQuitado) {
                $observaciones .= " Al cambiar el servicio se quita a {$tecnicoQuitado->nombre_completo}.";
            }

            HistorialEstado::create([
                'incidencia_id' => $incidencia->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $incidencia->estado,
                'usuario_id' => Auth::id(),
                'fecha_cambio' => now(),
                'observaciones' => $observaciones,
            ]);

            $tecnicoQuitado?->actualizarDisponibilidad();
        });

        return redirect()->route('admin.incidencias.show', $incidencia)->with('success', "Aviso {$incidencia->localizador} modificado");
    }

    //Listas para los desplegables del formulario de create y edit
    private function datosFormulario(): array {
        return [
            'clientes' => Usuario::where('rol', 'particular')->orderBy('nombre')->get(),
            'especialidades' => Especialidad::orderBy('nombre_especialidad')->get(),
            'zonas' => Zona::orderBy('nombre')->get(),
        ];
    }

    //PATCH /admin/incidencias/{incidencia}/asignar
    public function asignar(Request $request, Incidencia $incidencia) {

        if (!in_array($incidencia->estado, self::ESTADOS_MODIFICABLES)) {
            return back()->with('error', 'Solo se puede asignar técnico a incidencias en estado Pendiente o Asignada.');
        }

        //Aseguramos que el técnico exista y sea de la especialidad de la incidencia
        $datos = $request->validate([
            'tecnico_id' => [
                'required',
                Rule::exists('tecnicos', 'id')->where('especialidad_id', $incidencia->especialidad_id),
            ],
        ], [
            'tecnico_id.required' => 'Elige un técnico.',
            'tecnico_id.exists' => 'El técnico elegido no es de la especialidad de esta incidencia.',
        ]);

        if ($incidencia->tecnico_id == $datos['tecnico_id']) {
            return back()->with('error', 'La incidencia ya está asignada a ese técnico.');
        }

        $nuevo = Tecnico::find($datos['tecnico_id']);
        $anterior = $incidencia->tecnico;

        DB::transaction(function () use ($incidencia, $nuevo, $anterior) {
            $estadoAnterior = $incidencia->estado;

            $incidencia->update([
                'tecnico_id' => $nuevo->id,
                'estado' => 'Asignada',
            ]);

            HistorialEstado::create([
                'incidencia_id' => $incidencia->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => 'Asignada',
                'usuario_id' => Auth::id(),
                'fecha_cambio' => now(),
                'observaciones' => $anterior
                    ? "Reasignada de {$anterior->nombre_completo} a {$nuevo->nombre_completo} por el administrador."
                    : "Asignada a {$nuevo->nombre_completo} por el administrador.",
            ]);

            $nuevo->actualizarDisponibilidad();
            $anterior?->actualizarDisponibilidad();
        });

        return redirect()->route('admin.incidencias.show', $incidencia)
            ->with('success', "Incidencia {$incidencia->localizador} asignada a {$nuevo->nombre_completo}.");
    }

    //PATCH /admin/incidencia/{incidencia}/cancelar
    //A diferencia del cliente y la gestora, el admin no tiene el límite de 48h
    public function cancelar(Request $request, Incidencia $incidencia) {
        
        if (!in_array($incidencia->estado, self::ESTADOS_MODIFICABLES)) {
        return back()->with('error', 'Solo se puede cancelar incidencias en estado Pendiente o Asignada.');
        }

        $datos = $request->validate([
            'motivo' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($incidencia, $datos) {
            $estadoAnterior = $incidencia->estado;
            $incidencia->update(['estado' => 'Cancelada']);

            HistorialEstado::create([
                'incidencia_id' => $incidencia->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => 'Cancelada',
                'usuario_id' => Auth::id(),
                'fecha_cambio' => now(),
                'observaciones' => $datos['motivo'] ?? 'Incidencia cancelada por el administrador.',
            ]);

            $incidencia->tecnico?->actualizarDisponibilidad();
        });

        return redirect()->route('admin.incidencias.show', $incidencia)
            ->with('success', "La incidencia {$incidencia->localizador} ha sido cancelada.");
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Comunidad;
use App\Models\EmpresaGestora;
use App\Models\Especialidad;
use App\Models\HistorialEstado;
use App\Models\Incidencia;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GestoraController extends Controller
{
    // Empresa gestora del usuario que ha iniciado sesión
    private function empresa(): EmpresaGestora
    {
        $empresa = Auth::user()->empresaGestora;

        if (!$empresa) {
            abort(403, 'Tu usuario no tiene ninguna empresa gestora asociada.');
        }

        return $empresa;
    }

    // Solo se puede ver o tocar una incidencia si es de una comunidad de la gestora
    private function comprobarPropia(Incidencia $incidencia): void
    {
        $esSuya = $this->empresa()->comunidades()->where('id', $incidencia->comunidad_id)->exists();

        if (!$esSuya) {
            abort(403, 'Esta incidencia no pertenece a ninguna de tus comunidades.');
        }
    }

    // Portada del panel con un resumen de la gestora
    public function dashboard()
    {
        $empresa = $this->empresa();
        $idsComunidades = $empresa->comunidades()->pluck('id');

        $totalComunidades = $idsComunidades->count();
        $totalIncidencias = Incidencia::whereIn('comunidad_id', $idsComunidades)->count();
        $totalComisiones = $empresa->comisiones()->sum('importe_comision');

        return view('gestora.dashboard', compact('empresa', 'totalComunidades', 'totalIncidencias', 'totalComisiones'));
    }

    // Listado de las comunidades de la gestora (solo las suyas)
    public function comunidades()
    {
        $comunidades = $this->empresa()->comunidades()
            ->with('zona')
            ->withCount('incidencias')
            ->orderBy('nombre')
            ->get();

        return view('gestora.comunidades', compact('comunidades'));
    }

    // Incidencias de todas las comunidades de la gestora
    public function incidencias()
    {
        $idsComunidades = $this->empresa()->comunidades()->pluck('id');

        $incidencias = Incidencia::with(['comunidad', 'especialidad', 'tecnico'])
            ->whereIn('comunidad_id', $idsComunidades)
            ->orderByDesc('created_at')
            ->get();

        return view('gestora.incidencias.index', compact('incidencias'));
    }

    // Formulario para crear una incidencia en nombre de un vecino
    public function crearIncidencia()
    {
        $comunidades = $this->empresa()->comunidades()->orderBy('nombre')->get();
        $especialidades = Especialidad::orderBy('nombre_especialidad')->get();

        return view('gestora.incidencias.create', compact('comunidades', 'especialidades'));
    }

    // Guarda la incidencia en estado Pendiente
    public function guardarIncidencia(Request $request)
    {
        $empresa = $this->empresa();

        $datos = $request->validate([
            // La comunidad tiene que existir y ser de esta gestora
            'comunidad_id' => ['required', Rule::exists('comunidades', 'id')->where('empresa_gestora_id', $empresa->id)],
            'especialidad_id' => ['required', 'exists:especialidades,id'],
            'vecino_nombre' => ['required', 'string', 'max:100'],
            'vecino_piso' => ['nullable', 'string', 'max:20'],
            'vecino_telefono' => ['required', 'string', 'max:20'],
            'descripcion' => ['required', 'string'],
            'fecha_servicio' => ['required', 'date', 'after:now'],
            'tipo_urgencia' => ['required', 'in:Estándar,Urgente'],
        ]);

        $fechaServicio = Carbon::parse($datos['fecha_servicio']);

        // Regla del Producto 2: las estándar con 48 horas de antelación como mínimo
        if ($datos['tipo_urgencia'] === 'Estándar' && $fechaServicio->lt(now()->addHours(48))) {
            return back()
                ->withErrors(['fecha_servicio' => 'Las incidencias estándar necesitan al menos 48 horas de antelación.'])
                ->withInput();
        }

        $comunidad = Comunidad::find($datos['comunidad_id']);

        // Los datos del vecino se guardan junto a la descripción
        $vecino = 'Vecino: ' . $datos['vecino_nombre'];
        if (!empty($datos['vecino_piso'])) {
            $vecino .= ' (' . $datos['vecino_piso'] . ')';
        }
        $vecino .= ' - Tel. ' . $datos['vecino_telefono'];

        $incidencia = DB::transaction(function () use ($datos, $fechaServicio, $comunidad, $vecino) {
            // Mismo formato de localizador que el resto de la aplicación
            do {
                $localizador = 'REP-' . strtoupper(Str::random(8));
            } while (Incidencia::where('localizador', $localizador)->exists());

            $incidencia = Incidencia::create([
                'localizador' => $localizador,
                'cliente_id' => Auth::id(),
                'tecnico_id' => null,
                'especialidad_id' => $datos['especialidad_id'],
                'comunidad_id' => $comunidad->id,
                'zona_id' => $comunidad->zona_id,
                'descripcion' => $datos['descripcion'] . "\n\n" . $vecino,
                'direccion' => $comunidad->direccion,
                'fecha_servicio' => $fechaServicio,
                'tipo_urgencia' => $datos['tipo_urgencia'],
                'estado' => 'Pendiente',
            ]);

            HistorialEstado::create([
                'incidencia_id' => $incidencia->id,
                'estado_anterior' => null,
                'estado_nuevo' => 'Pendiente',
                'usuario_id' => Auth::id(),
                'fecha_cambio' => now(),
                'observaciones' => 'Incidencia creada por la empresa gestora.',
            ]);

            return $incidencia;
        });

        return redirect()->route('gestora.incidencias.show', $incidencia)
            ->with('success', "Incidencia {$incidencia->localizador} creada en estado Pendiente.");
    }

    // Detalle de una incidencia con su historial
    public function verIncidencia(Incidencia $incidencia)
    {
        $this->comprobarPropia($incidencia);

        $incidencia->load(['comunidad.zona', 'especialidad', 'tecnico', 'comision']);

        $historial = $incidencia->historialEstados()
            ->with('usuario')
            ->orderBy('fecha_cambio')
            ->get();

        return view('gestora.incidencias.show', compact('incidencia', 'historial'));
    }

    // Cancelar: solo Pendiente o Asignada y con más de 48 horas de margen
    public function cancelarIncidencia(Incidencia $incidencia)
    {
        $this->comprobarPropia($incidencia);

        if (!in_array($incidencia->estado, ['Pendiente', 'Asignada'])) {
            return back()->with('error', 'Solo se pueden cancelar incidencias en estado Pendiente o Asignada.');
        }

        if ($incidencia->fecha_servicio->lt(now()->addHours(48))) {
            return back()->with('error', 'No se puede cancelar si faltan menos de 48 horas para la cita.');
        }

        DB::transaction(function () use ($incidencia) {
            $estadoAnterior = $incidencia->estado;

            $incidencia->update(['estado' => 'Cancelada']);

            HistorialEstado::create([
                'incidencia_id' => $incidencia->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => 'Cancelada',
                'usuario_id' => Auth::id(),
                'fecha_cambio' => now(),
                'observaciones' => 'Incidencia cancelada por la empresa gestora.',
            ]);
        });

        return redirect()->route('gestora.incidencias.show', $incidencia)
            ->with('success', "La incidencia {$incidencia->localizador} ha sido cancelada.");
    }
        // Liquidaciones: servicios finalizados con comisión, agrupados por mes
    public function liquidaciones()
    {
        $comisiones = $this->empresa()->comisiones()
            // Por seguridad, solo comisiones de incidencias que estén Finalizadas
            ->whereHas('incidencia', fn ($consulta) => $consulta->where('estado', 'Finalizada'))
            ->with(['incidencia.comunidad', 'incidencia.especialidad'])
            ->orderByDesc('fecha_generacion')
            ->get();

        // Agrupamos por el mes de finalización (la comisión se genera al finalizar)
        $porMes = $comisiones->groupBy(fn ($comision) => $comision->fecha_generacion->format('Y-m'));

        $totalGeneral = $comisiones->sum('importe_comision');

        return view('gestora.liquidaciones', compact('porMes', 'totalGeneral'));
    }
}
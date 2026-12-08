<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmpresaGestora;
use Illuminate\Http\Request;

class LiquidacionController extends Controller
{
    // Liquidaciones de cada empresa gestora: servicios finalizados, desglose y total por mes
    public function index(Request $request)
    {
        $gestoras = EmpresaGestora::orderBy('nombre_empresa')->get();

        // Gestora elegida en el selector; si no se ha elegido ninguna, la primera
        $gestora = $request->filled('gestora')
            ? EmpresaGestora::findOrFail($request->integer('gestora'))
            : $gestoras->first();

        $porMes = collect();
        $totalGeneral = 0;

        if ($gestora) {
            // Misma consulta que usa el panel de la gestora, para que los importes coincidan
            $comisiones = $gestora->comisionesFinalizadas()
                ->with(['incidencia.comunidad', 'incidencia.especialidad'])
                ->orderByDesc('fecha_generacion')
                ->get();

            // Agrupadas por el mes de finalización
            $porMes = $comisiones->groupBy(fn ($comision) => $comision->fecha_generacion->format('Y-m'));
            $totalGeneral = $comisiones->sum('importe_comision');
        }

        return view('admin.liquidaciones.index', compact('gestoras', 'gestora', 'porMes', 'totalGeneral'));
    }
}
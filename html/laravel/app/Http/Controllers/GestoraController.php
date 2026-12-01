<?php

namespace App\Http\Controllers;

use App\Models\EmpresaGestora;
use App\Models\Incidencia;
use Illuminate\Support\Facades\Auth;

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
}
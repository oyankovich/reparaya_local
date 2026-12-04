<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zona;
use Illuminate\Http\JsonResponse;

class ServicioZonaController extends Controller
{
    // GET /api/servicios/zonas
    // Servicios finalizados por zona y su porcentaje sobre el total (sin datos personales)
    public function index(): JsonResponse
    {
        // Cada zona con el número de incidencias Finalizadas, calculado por la base de datos
        $zonas = Zona::withCount([
                'incidencias as servicios_realizados' => fn ($consulta) => $consulta->where('estado', 'Finalizada'),
            ])
            ->orderBy('nombre')
            ->get()
            ->filter(fn ($zona) => $zona->servicios_realizados > 0);

        $total = $zonas->sum('servicios_realizados');

        // Si no hay servicios finalizados: colección vacía y total 0, sin dividir entre cero
        if ($total === 0) {
            return response()->json([
                'data' => [],
                'total_servicios_realizados' => 0,
            ], 200, [], JSON_PRESERVE_ZERO_FRACTION);
        }

        $data = $zonas->map(fn ($zona) => [
            'zona' => $zona->nombre,
            'servicios_realizados' => $zona->servicios_realizados,
            'porcentaje_total' => round($zona->servicios_realizados * 100 / $total, 2),
        ])->values();

        return response()->json([
            'data' => $data,
            'total_servicios_realizados' => $total,
        ], 200, [], JSON_PRESERVE_ZERO_FRACTION);
    }
}
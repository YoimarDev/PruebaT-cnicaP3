<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function reporteVentas(): JsonResponse
    {
        // Agrupamos por producto: total unidades y total ingresos (usando field total)
        $rows = DB::table('productos as p')
            ->join('ventas as v', 'v.producto_id', '=', 'p.id')
            ->select(
                'p.nombre as producto',
                DB::raw('COALESCE(SUM(v.cantidad), 0) as total_vendido'),
                DB::raw('COALESCE(SUM(v.total), 0) as ingresos')
            )
            ->groupBy('p.id', 'p.nombre')
            ->orderByDesc('total_vendido')
            ->get();

        return response()->json($rows);
    }
}

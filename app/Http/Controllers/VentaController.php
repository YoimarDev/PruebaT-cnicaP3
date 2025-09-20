<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Services\VentaService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class VentaController extends Controller
{
    public function __construct(private VentaService $ventaService) {}

    public function store(StoreVentaRequest $request): JsonResponse
    {
        $data = $request->validated();
        try {
            $venta = $this->ventaService->registrarVenta((int)$data['producto_id'], (int)$data['cantidad']);
            return response()->json(['data' => $venta], 201);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}

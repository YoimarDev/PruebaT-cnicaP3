<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 0);

        $query = Producto::select('id', 'nombre', 'precio', 'stock')->orderBy('id');

        if ($perPage > 0) {
            $productos = $query->paginate($perPage);
            return response()->json([
                'data' => $productos->items(),
                'meta' => [
                    'current_page' => $productos->currentPage(),
                    'per_page' => $productos->perPage(),
                    'total' => $productos->total(),
                    'last_page' => $productos->lastPage(),
                ],
            ]);
        }

        return response()->json(['data' => $query->get()]);
    }

    public function store(StoreProductoRequest $request): JsonResponse
    {
        $producto = Producto::create($request->validated());
        return response()->json(['data' => $producto], 201);
    }

    public function show(Producto $producto): JsonResponse
    {
        return response()->json(['data' => $producto]);
    }

    public function update(UpdateProductoRequest $request, Producto $producto): JsonResponse
    {
        $producto->update($request->validated());
        return response()->json(['data' => $producto]);
    }

    public function destroy(Producto $producto): JsonResponse
    {
        $producto->delete();
        return response()->json(null, 204);
    }
}

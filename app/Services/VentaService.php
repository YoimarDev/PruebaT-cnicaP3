<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\DatabaseManager;
use RuntimeException;

class VentaService
{
    public function registrarVenta(int $productoId, int $cantidad): Venta
    {
        return DB::transaction(function () use ($productoId, $cantidad) {
            /** @var Producto|null $producto */
            $producto = Producto::lockForUpdate()->find($productoId);

            if (! $producto) {
                throw new RuntimeException('Producto no encontrado');
            }

            if ($producto->stock < $cantidad) {
                throw new RuntimeException('Stock insuficiente');
            }

            $precioUnitario = (float) $producto->precio;
            $total = round($precioUnitario * $cantidad, 2);

            // Crear la venta
            $venta = Venta::create([
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'total' => $total,
            ]);

            // Decrementar stock
            $producto->stock -= $cantidad;
            $producto->save();

            return $venta;
        });
    }
}
    
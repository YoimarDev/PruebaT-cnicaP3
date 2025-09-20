<?php
declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Venta;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $productos = Producto::all();

        if ($productos->isEmpty()) {
            // Si por alguna razón no hay productos, crear algunos
            Producto::factory()->count(10)->create(['stock' => 100]);
            $productos = Producto::all();
        }

        // Para cada producto generamos entre 1 y 5 ventas con cantidades aleatorias
        foreach ($productos as $producto) {
            $veces = rand(1, 5);
            for ($i = 0; $i < $veces; $i++) {
                $cantidad = rand(1, 10);
                Venta::create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'total' => round($producto->precio * $cantidad, 2),
                    'vendido_en' => now()->subDays(rand(0, 30)),
                ]);
            }
        }
    }
}

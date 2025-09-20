<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class VentaFactory extends Factory
{
    protected $model = Venta::class;

    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(), // crea producto si no se pasa uno
            'cantidad' => $this->faker->numberBetween(1, 10),
            'precio_unitario' => 0, // se ajustará en afterCreating
            'total' => 0, // se ajustará en afterCreating
            'vendido_en' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Venta $venta) {
            // Si el precio_unitario no fue sobrescrito, tomar el precio actual del producto
            if (empty($venta->precio_unitario) || $venta->precio_unitario == 0) {
                $precio = $venta->producto->precio ?? 0;
                $venta->precio_unitario = $precio;
                $venta->total = round($precio * $venta->cantidad, 2);
                $venta->save();
            }
        });
    }
}

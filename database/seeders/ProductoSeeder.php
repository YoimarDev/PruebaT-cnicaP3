<?php
declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 10 productos con stock suficiente para las ventas de demo
        Producto::factory()->count(10)->create([
            'stock' => 100,
        ]);
    }
}

<?php
declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Venta;

final class ReporteVentasTest extends TestCase
{
    use RefreshDatabase;

    public function test_reporte_ventas_agrega_total_y_ingresos(): void
    {
        $p1 = Producto::factory()->create(['nombre' => 'Manzana', 'precio' => 10.00, 'stock' => 100]);
        Venta::create(['producto_id' => $p1->id, 'cantidad' => 5, 'precio_unitario' => 10.00, 'total' => 50.00]);

        $p2 = Producto::factory()->create(['nombre' => 'Pera', 'precio' => 8.00, 'stock' => 100]);
        Venta::create(['producto_id' => $p2->id, 'cantidad' => 2, 'precio_unitario' => 8.00, 'total' => 16.00]);

        $response = $this->getJson('/api/v1/reporte-ventas');

        $response->assertStatus(200);
        $data = $response->json();

        // Buscar Manzana en el array
        $manzana = collect($data)->firstWhere('producto', 'Manzana');
        $this->assertNotNull($manzana);
        $this->assertEquals(5, (int)$manzana['total_vendido']);
        $this->assertEquals(50.00, (float)$manzana['ingresos']);
    }
}

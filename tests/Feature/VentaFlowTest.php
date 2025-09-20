<?php
declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Venta;

final class VentaFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrar_venta_decrementa_stock_y_crea_venta(): void
    {
        $producto = Producto::factory()->create(['stock' => 10, 'precio' => 5.00]);

        $response = $this->postJson('/api/v1/ventas', [
            'producto_id' => $producto->id,
            'cantidad' => 3,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('ventas', [
            'producto_id' => $producto->id,
            'cantidad' => 3,
        ]);

        $producto->refresh();
        $this->assertEquals(7, $producto->stock);
    }
}

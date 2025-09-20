## Prueba Técnica — Parte 3 (Proyecto: CRUD + API)

### Resumen
Implementación de un mini-software de ventas en Laravel con:
- Tablas: `productos(id,nombre,precio,stock)` y `ventas(id,producto_id,cantidad,precio_unitario,total,vendido_en)`.
- CRUD de productos (API).
- Endpoint para registrar ventas que descuenta stock automáticamente.
- Endpoint `GET /api/v1/reporte-ventas` que devuelve JSON con `{ producto, total_vendido, ingresos }`.

### Requisitos
- PHP >= 8.2
- Composer
- MySQL local (127.0.0.1:3306) 

### Archivos relevantes
- `app/Http/Controllers/ProductosController.php`
- `app/Http/Controllers/VentaController.php`
- `app/Http/Controllers/ReporteController.php`
- `app/Http/Requests/StoreProductoRequest.php`
- `app/Http/Requests/UpdateProductoRequest.php`
- `app/Http/Resources/StoreVentaRequest.php`
- `app/Models/Producto.php`
- `app/Models/Venta.php`
- `app/Http/Services/VentaService.php`
- `database/migrations/*_create_productos_table.php`
- `database/migrations/*_create_ventas_table.php`
- `database/factories/ProductoFactory.php`
- `database/factories/VentaFactory.php`
- `database/seeders/DatabaseSeeder.php`
- `database/seeders/ProductoSeeder.php`
- `database/seeders/VentaSeeder.php`
- `routes/api.php`
- `tests/Feature/ReporteVentasTest.php`
- `tests/Feature/VentaFlowTest.php`


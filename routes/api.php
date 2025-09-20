<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ReporteController;

Route::prefix('v1')->group(function () {
    // Productos - CRUD + index
    Route::apiResource('productos', ProductosController::class)->only(['index','store','show','update','destroy']);

    // Registrar venta
    Route::post('ventas', [VentaController::class, 'store']);

    // Reporte de ventas
    Route::get('reporte-ventas', [ReporteController::class, 'reporteVentas']);
});

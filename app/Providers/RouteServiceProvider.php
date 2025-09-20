<?php
declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Define el path al "home" de la app 
     * @var string
     */
    public const HOME = '/home';

    /**
     * Bootstrap any route bindings or pattern filters.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // Carga las rutas API (prefijo "api" por convención)
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Carga las rutas web
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
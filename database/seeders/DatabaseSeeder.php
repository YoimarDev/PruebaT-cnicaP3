<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usuario de ejemplo (para pruebas rápidas)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seeders principales para la demo de la aplicación
        $this->call([
            ProductoSeeder::class,
            VentaSeeder::class,
        ]);
    }
}

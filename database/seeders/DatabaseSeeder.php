<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario de prueba para autenticación
        User::factory()->create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@gestionproyectos.com',
        ]);

        // Crear algunos usuarios adicionales para pruebas
        User::factory()->create([
            'name' => 'Juan Pérez',
            'email' => 'juan.perez@empresa.com',
        ]);

        User::factory()->create([
            'name' => 'Laura Sánchez',
            'email' => 'laura.sanchez@empresa.com',
        ]);

        // Ejecutar el seeder de proyectos
        $this->call([
            ProjectSeeder::class,
        ]);
    }
}

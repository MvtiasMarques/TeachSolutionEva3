<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    /**
     * Ejecuta la siembra de datos de ejemplo para proyectos
     */
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Sistema de Gestión Empresarial',
                'description' => 'Desarrollo de un sistema completo para la gestión de recursos humanos, inventario y finanzas de empresas medianas.',
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addDays(60),
                'status' => 'in_progress',
                'budget' => 150000.00,
                'client_name' => 'Corporación TechAdvance',
                'project_manager' => 'María González'
            ],
            [
                'name' => 'Plataforma E-Learning',
                'description' => 'Creación de una plataforma educativa online con sistema de videoconferencias, evaluaciones automáticas y seguimiento de progreso.',
                'start_date' => Carbon::now()->subDays(15),
                'end_date' => Carbon::now()->addDays(45),
                'status' => 'planning',
                'budget' => 89500.00,
                'client_name' => 'Instituto Educativo Digital',
                'project_manager' => 'Carlos Rodríguez'
            ],
            [
                'name' => 'App Móvil de Delivery',
                'description' => 'Aplicación móvil para pedidos de comida con geolocalización, pagos integrados y sistema de calificaciones.',
                'start_date' => Carbon::now()->subDays(90),
                'end_date' => Carbon::now()->subDays(10),
                'status' => 'completed',
                'budget' => 75000.00,
                'client_name' => 'RestaurantesYa S.A.',
                'project_manager' => 'Ana Martínez'
            ],
            [
                'name' => 'Portal de Salud Digital',
                'description' => 'Sistema web para gestión de citas médicas, historiales clínicos y telemedicina.',
                'start_date' => Carbon::now()->addDays(10),
                'end_date' => Carbon::now()->addDays(120),
                'status' => 'planning',
                'budget' => 200000.00,
                'client_name' => 'Clínica Médica Integral',
                'project_manager' => 'Dr. Luis Fernández'
            ],
            [
                'name' => 'Sistema de Inventario IoT',
                'description' => 'Plataforma para monitoreo automático de inventarios usando sensores IoT y análisis predictivo.',
                'start_date' => Carbon::now()->subDays(5),
                'end_date' => Carbon::now()->addDays(90),
                'status' => 'in_progress',
                'budget' => 125000.00,
                'client_name' => 'LogísticaPro Ltda.',
                'project_manager' => 'Roberto Silva'
            ]
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}

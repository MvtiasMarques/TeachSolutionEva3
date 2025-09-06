<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí es donde puedes registrar las rutas API para tu aplicación. Estas
| rutas son cargadas por el RouteServiceProvider y todas ellas serán
| asignadas al grupo de middleware "api". ¡Crea algo increíble!
|
*/

// Rutas públicas para autenticación
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Ruta para obtener información del usuario autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rutas protegidas para autenticación
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('profile', [AuthController::class, 'profile']);
});

// Rutas protegidas de la API para gestión de proyectos
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Rutas para el manejo completo de proyectos (CRUD)
    Route::apiResource('projects', ProjectController::class);
    
    // Si prefieres rutas más explícitas, puedes usar estas en su lugar:
    /*
    Route::get('projects', [ProjectController::class, 'index']);           // GET /api/projects
    Route::post('projects', [ProjectController::class, 'store']);          // POST /api/projects
    Route::get('projects/{id}', [ProjectController::class, 'show']);       // GET /api/projects/{id}
    Route::put('projects/{id}', [ProjectController::class, 'update']);     // PUT /api/projects/{id}
    Route::patch('projects/{id}', [ProjectController::class, 'update']);   // PATCH /api/projects/{id}
    Route::delete('projects/{id}', [ProjectController::class, 'destroy']); // DELETE /api/projects/{id}
    */
});

// Rutas adicionales para estadísticas (opcional, por si las necesitas)
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Obtener proyectos activos
    Route::get('projects/status/active', function () {
        return \App\Models\Project::active()->get();
    });
    
    // Obtener proyectos completados
    Route::get('projects/status/completed', function () {
        return \App\Models\Project::completed()->get();
    });
});

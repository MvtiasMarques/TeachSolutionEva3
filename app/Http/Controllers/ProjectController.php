<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    /**
     * Obtiene todos los proyectos del sistema
     * GET /api/projects
     */
    public function index()
    {
        try {
            $projects = Project::all();
            
            return response()->json($projects, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los proyectos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crea un nuevo proyecto en la base de datos
     * POST /api/projects
     */
    public function store(Request $request)
    {
        // Validación de campos requeridos
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'client_name' => 'required|string|max:255',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:planning,in_progress,completed,cancelled',
            'budget' => 'nullable|numeric|min:0',
            'project_manager' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos de entrada inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $project = Project::create($request->all());
            
            return response()->json($project, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear el proyecto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene un proyecto específico por su ID
     * GET /api/projects/{id}
     */
    public function show($id)
    {
        try {
            $project = Project::find($id);
            
            if (!$project) {
                return response()->json([
                    'message' => 'Proyecto no encontrado'
                ], 404);
            }
            
            return response()->json($project, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el proyecto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualiza un proyecto existente
     * PUT/PATCH /api/projects/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $project = Project::find($id);
            
            if (!$project) {
                return response()->json([
                    'message' => 'Proyecto no encontrado'
                ], 404);
            }

            // Validación de campos para actualización
            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|required|string',
                'start_date' => 'sometimes|required|date',
                'client_name' => 'sometimes|required|string|max:255',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'status' => 'nullable|in:planning,in_progress,completed,cancelled',
                'budget' => 'nullable|numeric|min:0',
                'project_manager' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Datos de entrada inválidos',
                    'errors' => $validator->errors()
                ], 422);
            }

            $project->update($request->all());
            
            return response()->json($project, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar el proyecto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina un proyecto del sistema
     * DELETE /api/projects/{id}
     */
    public function destroy($id)
    {
        try {
            $project = Project::find($id);
            
            if (!$project) {
                return response()->json([
                    'message' => 'Proyecto no encontrado'
                ], 404);
            }
            
            $project->delete();
            
            return response()->json([], 204);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar el proyecto',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

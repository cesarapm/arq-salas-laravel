<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collaborator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CollaboratorController extends Controller
{
    /**
     * Obtener todos los colaboradores (admins y gerentes) o el vinculado (auditor)
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role === 'admin' || $user->role === 'gerente') {
                // Admins y Gerentes ven todos los colaboradores con sus períodos y puntajes
                $collaborators = Collaborator::with([
                    'evaluationPeriods' => function($query) {
                        $query->with('indicatorScores');
                    }
                ])->orderBy('name')->get();
            } else {
                // Auditors solo ven su colaborador vinculado
                if (!$user->linked_collab_id) {
                    return response()->json([
                        'success' => true,
                        'collaborators' => []
                    ]);
                }
                
                $collaborators = Collaborator::with([
                    'evaluationPeriods' => function($query) {
                        $query->with('indicatorScores');
                    }
                ])->where('id', $user->linked_collab_id)->get();
            }
            
            // Transformar datos al formato esperado por el frontend
            $transformedData = $collaborators->map(function($collab) {
                $periods = [];
                foreach ($collab->evaluationPeriods as $period) {
                    $periods[$period->period_name] = [
                        'id' => $period->id,
                        'scores' => $period->getScoresArray(),
                        'commitment' => $period->commitment ?? ''
                    ];
                }
                
                return [
                    'id' => $collab->id,
                    'name' => $collab->name,
                    'branch' => $collab->branch,
                    'role' => $collab->role,
                    'area' => $collab->area,
                    'periods' => $periods
                ];
            });
            
            return response()->json([
                'success' => true,
                'collaborators' => $transformedData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener colaboradores: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo colaborador (solo admins)
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden crear colaboradores'
                ], 403);
            }
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'branch' => 'nullable|string|max:255',
                'role' => 'nullable|string|max:255',
                'area' => 'nullable|string|max:255',
            ]);
            
            $collaborator = Collaborator::create([
                'name' => $validated['name'],
                'branch' => $validated['branch'] ?? null,
                'role' => $validated['role'] ?? null,
                'area' => $validated['area'] ?? 'General',
                'created_by' => $user->id,
            ]);
            
            // Crear período por defecto
            $period = $collaborator->getActivePeriod('Semana Actual');
            
            return response()->json([
                'success' => true,
                'collaborator' => [
                    'id' => $collaborator->id,
                    'name' => $collaborator->name,
                    'branch' => $collaborator->branch,
                    'role' => $collaborator->role,
                    'area' => $collaborator->area,
                    'periods' => [
                        'Semana Actual' => [
                            'id' => $period->id,
                            'scores' => [],
                            'commitment' => ''
                        ]
                    ]
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear colaborador: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un colaborador (solo admins)
     */
    public function update(Request $request, $id)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden editar colaboradores'
                ], 403);
            }
            
            $collaborator = Collaborator::findOrFail($id);
            
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'branch' => 'nullable|string|max:255',
                'role' => 'nullable|string|max:255',
                'area' => 'nullable|string|max:255',
            ]);
            
            $collaborator->update($validated);
            
            // Recargar con relaciones
            $collaborator->load(['evaluationPeriods.indicatorScores']);
            
            $periods = [];
            foreach ($collaborator->evaluationPeriods as $period) {
                $periods[$period->period_name] = [
                    'id' => $period->id,
                    'scores' => $period->getScoresArray(),
                    'commitment' => $period->commitment ?? ''
                ];
            }
            
            return response()->json([
                'success' => true,
                'collaborator' => [
                    'id' => $collaborator->id,
                    'name' => $collaborator->name,
                    'branch' => $collaborator->branch,
                    'role' => $collaborator->role,
                    'area' => $collaborator->area,
                    'periods' => $periods
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Colaborador no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar colaborador: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un colaborador (solo admins)
     */
    public function destroy($id)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden eliminar colaboradores'
                ], 403);
            }
            
            $collaborator = Collaborator::findOrFail($id);
            
            // Soft delete
            $collaborator->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Colaborador eliminado correctamente'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Colaborador no encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar colaborador: ' . $e->getMessage()
            ], 500);
        }
    }
}

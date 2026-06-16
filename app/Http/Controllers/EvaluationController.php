<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collaborator;
use App\Models\EvaluationPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    /**
     * Actualizar puntajes de un período (solo admins)
     */
    public function updateScores(Request $request, $collaboratorId)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden actualizar puntajes'
                ], 403);
            }
            
            $validated = $request->validate([
                'period_name' => 'required|string|max:255',
                'indicator_id' => 'required|string|max:255',
                'score' => 'required|integer|min:0|max:100',
            ]);
            
            $collaborator = Collaborator::findOrFail($collaboratorId);
            
            // Obtener o crear el período
            $period = $collaborator->evaluationPeriods()->firstOrCreate(
                ['period_name' => $validated['period_name']],
                ['commitment' => '']
            );
            
            // Actualizar o crear el puntaje
            $indicatorScore = $period->setScore($validated['indicator_id'], $validated['score']);
            
            return response()->json([
                'success' => true,
                'message' => 'Puntaje actualizado correctamente',
                'data' => [
                    'period_id' => $period->id,
                    'indicator_id' => $indicatorScore->indicator_id,
                    'score' => $indicatorScore->score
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
                'message' => 'Error al actualizar puntaje: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar compromiso de un período (solo admins)
     */
    public function updateCommitment(Request $request, $collaboratorId)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden actualizar compromisos'
                ], 403);
            }
            
            $validated = $request->validate([
                'period_name' => 'required|string|max:255',
                'commitment' => 'nullable|string',
            ]);
            
            $collaborator = Collaborator::findOrFail($collaboratorId);
            
            // Obtener o crear el período
            $period = $collaborator->evaluationPeriods()->firstOrCreate(
                ['period_name' => $validated['period_name']],
                ['commitment' => '']
            );
            
            // Actualizar el compromiso
            $period->update([
                'commitment' => $validated['commitment'] ?? ''
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Compromiso actualizado correctamente',
                'data' => [
                    'period_id' => $period->id,
                    'commitment' => $period->commitment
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
                'message' => 'Error al actualizar compromiso: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar período (crear si no existe)
     */
    public function changePeriod(Request $request, $collaboratorId)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden cambiar períodos'
                ], 403);
            }
            
            $validated = $request->validate([
                'period_name' => 'required|string|max:255',
            ]);
            
            $collaborator = Collaborator::findOrFail($collaboratorId);
            
            // Obtener o crear el período
            $period = $collaborator->evaluationPeriods()->with('indicatorScores')->firstOrCreate(
                ['period_name' => $validated['period_name']],
                ['commitment' => '']
            );
            
            return response()->json([
                'success' => true,
                'period' => [
                    'id' => $period->id,
                    'period_name' => $period->period_name,
                    'scores' => $period->getScoresArray(),
                    'commitment' => $period->commitment ?? ''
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
                'message' => 'Error al cambiar período: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Renombrar un período (solo admins)
     */
    public function renamePeriod(Request $request, $collaboratorId)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden renombrar períodos'
                ], 403);
            }
            
            $validated = $request->validate([
                'old_name' => 'required|string|max:255',
                'new_name' => 'required|string|max:255',
            ]);
            
            $collaborator = Collaborator::findOrFail($collaboratorId);
            
            // Verificar que el período antiguo existe
            $oldPeriod = $collaborator->evaluationPeriods()
                ->where('period_name', $validated['old_name'])
                ->first();
            
            if (!$oldPeriod) {
                return response()->json([
                    'success' => false,
                    'message' => 'Período no encontrado'
                ], 404);
            }
            
            // Verificar que el nuevo nombre no existe
            $existingPeriod = $collaborator->evaluationPeriods()
                ->where('period_name', $validated['new_name'])
                ->first();
            
            if ($existingPeriod) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un período con ese nombre'
                ], 400);
            }
            
            // Renombrar
            $oldPeriod->update([
                'period_name' => $validated['new_name']
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Período renombrado correctamente',
                'period' => [
                    'id' => $oldPeriod->id,
                    'period_name' => $oldPeriod->period_name,
                    'scores' => $oldPeriod->getScoresArray(),
                    'commitment' => $oldPeriod->commitment ?? ''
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
                'message' => 'Error al renombrar período: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un período (solo admins)
     */
    public function deletePeriod(Request $request, $collaboratorId)
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los administradores pueden eliminar períodos'
                ], 403);
            }
            
            $validated = $request->validate([
                'period_name' => 'required|string|max:255',
            ]);
            
            $collaborator = Collaborator::findOrFail($collaboratorId);
            
            // Verificar que no sea el único período
            $periodsCount = $collaborator->evaluationPeriods()->count();
            
            if ($periodsCount <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el único período del colaborador'
                ], 400);
            }
            
            // Buscar y eliminar el período
            $period = $collaborator->evaluationPeriods()
                ->where('period_name', $validated['period_name'])
                ->first();
            
            if (!$period) {
                return response()->json([
                    'success' => false,
                    'message' => 'Período no encontrado'
                ], 404);
            }
            
            $period->delete();
            
            // Obtener el primer período restante
            $firstPeriod = $collaborator->evaluationPeriods()->with('indicatorScores')->first();
            
            return response()->json([
                'success' => true,
                'message' => 'Período eliminado correctamente',
                'first_period' => [
                    'id' => $firstPeriod->id,
                    'period_name' => $firstPeriod->period_name,
                    'scores' => $firstPeriod->getScoresArray(),
                    'commitment' => $firstPeriod->commitment ?? ''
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
                'message' => 'Error al eliminar período: ' . $e->getMessage()
            ], 500);
        }
    }
}

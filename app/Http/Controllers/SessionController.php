<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserSession;
use Carbon\Carbon;

class SessionController extends Controller
{
    /**
     * Obtener usuarios actualmente conectados
     */
    public function getActiveSessions()
    {
        try {
            $user = Auth::guard('web')->user();
            
            // Solo admins pueden ver sesiones
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para ver esta información'
                ], 403);
            }

            $activeSessions = UserSession::with('user')
                ->where('is_active', true)
                ->orderBy('login_at', 'desc')
                ->get()
                ->map(function ($session) {
                    $timeElapsed = Carbon::parse($session->login_at)->diffForHumans();
                    $durationSeconds = now()->diffInSeconds($session->login_at);
                    
                    return [
                        'id' => $session->id,
                        'user_name' => $session->user->name,
                        'user_email' => $session->user->email,
                        'user_role' => $session->user->role,
                        'login_at' => $session->login_at->format('Y-m-d H:i:s'),
                        'login_date' => $session->login_at->format('d/m/Y'),
                        'login_time' => $session->login_at->format('H:i:s'),
                        'time_elapsed' => $timeElapsed,
                        'duration_seconds' => $durationSeconds,
                        'duration_formatted' => $this->formatDuration($durationSeconds),
                        'ip_address' => $session->ip_address
                    ];
                });

            return response()->json([
                'success' => true,
                'active_sessions' => $activeSessions,
                'total' => $activeSessions->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener sesiones activas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener historial de sesiones
     */
    public function getSessionHistory(Request $request)
    {
        try {
            $user = Auth::guard('web')->user();
            
            // Solo admins pueden ver historial
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para ver esta información'
                ], 403);
            }

            $query = UserSession::with('user');

            // Filtrar por fecha si se especifica
            if ($request->has('date')) {
                $query->whereDate('login_at', $request->date);
            } else {
                // Por defecto, últimos 7 días
                $query->where('login_at', '>=', now()->subDays(7));
            }

            // Filtrar por usuario si se especifica
            if ($request->has('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            $sessions = $query->orderBy('login_at', 'desc')
                ->limit(100) // Limitar a 100 registros
                ->get()
                ->map(function ($session) {
                    return [
                        'id' => $session->id,
                        'user_name' => $session->user->name,
                        'user_email' => $session->user->email,
                        'user_role' => $session->user->role,
                        'login_at' => $session->login_at->format('Y-m-d H:i:s'),
                        'login_date' => $session->login_at->format('d/m/Y'),
                        'login_time' => $session->login_at->format('H:i:s'),
                        'logout_at' => $session->logout_at ? $session->logout_at->format('Y-m-d H:i:s') : null,
                        'logout_date' => $session->logout_at ? $session->logout_at->format('d/m/Y') : null,
                        'logout_time' => $session->logout_at ? $session->logout_at->format('H:i:s') : null,
                        'duration_seconds' => $session->duration_seconds,
                        'duration_formatted' => $session->duration_formatted,
                        'is_active' => $session->is_active,
                        'ip_address' => $session->ip_address
                    ];
                });

            return response()->json([
                'success' => true,
                'sessions' => $sessions,
                'total' => $sessions->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener historial: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estadísticas de sesiones
     */
    public function getSessionStats()
    {
        try {
            $user = Auth::guard('web')->user();
            
            if ($user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para ver esta información'
                ], 403);
            }

            $stats = [
                'currently_online' => UserSession::active()->count(),
                'today_logins' => UserSession::today()->count(),
                'today_unique_users' => UserSession::today()->distinct('user_id')->count(),
                'average_session_duration' => UserSession::where('logout_at', '!=', null)
                    ->whereDate('login_at', today())
                    ->avg('duration_seconds'),
                'total_sessions_last_7_days' => UserSession::where('login_at', '>=', now()->subDays(7))->count()
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Formatear duración en formato legible
     */
    private function formatDuration($seconds)
    {
        if (!$seconds) {
            return '0m';
        }

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        
        return "{$minutes}m";
    }
}

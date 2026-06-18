<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserSession;

class DashboardAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('dashboard');
        }
        return view('dashboard-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Buscar usuario por nickname, name o email
        $user = User::where('nickname', $request->username)
                    ->orWhere('name', $request->username)
                    ->orWhere('email', $request->username)
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Usar guard 'web' específicamente para sesiones
            Auth::guard('web')->login($user);
            $request->session()->regenerate();
            
            // Registrar la sesión en la base de datos
            UserSession::create([
                'user_id' => $user->id,
                'session_id' => $request->session()->getId(),
                'login_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'is_active' => true
            ]);
            
            return response()->json([
                'success' => true,
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Usuario o contraseña incorrectos'
        ], 401);
    }

    public function logout(Request $request)
    {
        // Registrar el logout en la sesión activa
        $sessionId = $request->session()->getId();
        $session = UserSession::where('session_id', $sessionId)
                             ->where('is_active', true)
                             ->first();
        
        if ($session) {
            $logoutTime = now();
            $duration = $logoutTime->diffInSeconds($session->login_at);
            
            $session->update([
                'logout_at' => $logoutTime,
                'duration_seconds' => $duration,
                'is_active' => false
            ]);
        }
        
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    public function dashboard()
    {
        return view('dashboard', [
            'user' => Auth::guard('web')->user()
        ]);
    }
}

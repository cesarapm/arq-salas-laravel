<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Login endpoint para la API de Vue
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        \Log::info('Login request:', $request->all());
        
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Buscar primero por nickname
        $user = User::where('nickname', $request->username)->first();
        
        \Log::info('Usuario buscado por nickname:', ['nickname' => $request->username, 'encontrado' => !!$user]);
        
        // Si no encuentra por nickname, buscar por nombre
        if (!$user) {
            $user = User::where('name', $request->username)->first();
            \Log::info('Usuario buscado por nombre:', ['name' => $request->username, 'encontrado' => !!$user]);
        }
        
        // Si tampoco encuentra por nombre, buscar por email
        if (!$user) {
            $user = User::where('email', $request->username)->first();
            \Log::info('Usuario buscado por email:', ['email' => $request->username, 'encontrado' => !!$user]);
        }

        if (!$user) {
            \Log::warning('Usuario no encontrado');
            return response()->json([
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos'
            ], 401);
        }

        if (!Hash::check($request->password, $user->password)) {
            \Log::warning('Contraseña incorrecta para usuario:', ['email' => $user->email]);
            return response()->json([
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos'
            ], 401);
        }

        // Crear token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;
        
        \Log::info('Login exitoso:', ['email' => $user->email, 'token' => substr($token, 0, 10) . '...']);

        return response()->json([
            'success' => true,
            'message' => 'Bienvenido ' . $user->name,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ], 200);
    }

    /**
     * Logout endpoint
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada correctamente'
        ], 200);
    }

    /**
     * Obtener usuario autenticado actual
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ], 200);
    }
}

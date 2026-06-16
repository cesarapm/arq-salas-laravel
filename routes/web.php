<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardAuthController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\CollaboratorController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\SessionController;

// Ruta principal redirige al dashboard o login
Route::get('/', function () {
    return auth('web')->check() ? redirect('/dashboard') : redirect('/login');
});

// Rutas de autenticación
Route::get('/login', [DashboardAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [DashboardAuthController::class, 'login']);
Route::post('/logout', [DashboardAuthController::class, 'logout'])->name('logout');

// Dashboard protegido con autenticación
Route::get('/dashboard', [DashboardAuthController::class, 'dashboard'])
    ->middleware('auth:web')
    ->name('dashboard');

// Gestión de usuarios (solo para admins)
Route::middleware(['auth:web'])->group(function () {
    Route::get('/users', [UserManagementController::class, 'index']);
    Route::post('/users', [UserManagementController::class, 'store']);
    Route::put('/users/{id}', [UserManagementController::class, 'update']);
    Route::delete('/users/{id}', [UserManagementController::class, 'destroy']);
});

// Gestión de colaboradores
Route::middleware(['auth:web'])->group(function () {
    Route::get('/collaborators', [CollaboratorController::class, 'index']);
    Route::post('/collaborators', [CollaboratorController::class, 'store']);
    Route::put('/collaborators/{id}', [CollaboratorController::class, 'update']);
    Route::delete('/collaborators/{id}', [CollaboratorController::class, 'destroy']);
});

// Gestión de evaluaciones
Route::middleware(['auth:web'])->group(function () {
    Route::post('/collaborators/{id}/scores', [EvaluationController::class, 'updateScores']);
    Route::post('/collaborators/{id}/commitment', [EvaluationController::class, 'updateCommitment']);
    Route::post('/collaborators/{id}/change-period', [EvaluationController::class, 'changePeriod']);
    Route::post('/collaborators/{id}/rename-period', [EvaluationController::class, 'renamePeriod']);
    Route::post('/collaborators/{id}/delete-period', [EvaluationController::class, 'deletePeriod']);
});

// Gestión de sesiones (solo para admins)
Route::middleware(['auth:web'])->group(function () {
    Route::get('/sessions/active', [SessionController::class, 'getActiveSessions']);
    Route::get('/sessions/history', [SessionController::class, 'getSessionHistory']);
    Route::get('/sessions/stats', [SessionController::class, 'getSessionStats']);
});

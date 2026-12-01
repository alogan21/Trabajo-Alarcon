<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalEstudianteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ESCENARIO B: Espacio exclusivo del Estudiante
Route::middleware(['auth', 'role:estudiante'])->group(function () {
    Route::get('/mi-portal', [PortalEstudianteController::class, 'index'])
        ->name('estudiante.portal');
});

// ESCENARIO A: Espacio reservado para el Administrador (bloqueado para estudiantes)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/matriculas', function () {
        return 'Módulo administrativo de matrículas (Aquí va la parte de Admin)';
    })->name('matriculas.index');
});
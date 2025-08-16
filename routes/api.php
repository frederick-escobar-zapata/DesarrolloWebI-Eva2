<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;
use App\Http\Middleware\AutenticacionUsuario;

// rutas publicas
// aca las ruta POST para iniciar sesión (login), retorna un token JWT si las credenciales son correctas
Route::post('/login', [AutenticacionController::class, 'Login'])->name('login');

// aca las ruta POST para registrar un nuevo usuario, retorna mensaje de éxito o errores de validación
Route::post('/registro', [AutenticacionController::class, 'Registro'])->name('registro');

// rutas privadas
// Grupo de rutas protegidas por el middleware AutenticacionUsuario (requieren token JWT)
Route::middleware([AutenticacionUsuario::class])->group(function () {
    Route::controller(AutenticacionController::class)->group(function () {
        // Ruta POST para cerrar sesión (logout), invalida el token JWT
        Route::post('logout', 'logout');
        // Ruta GET para obtener los datos del usuario autenticado
        Route::get('me', 'getUser');
    });
});
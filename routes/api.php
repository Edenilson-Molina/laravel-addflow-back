<?php
use Orion\Facades\Orion;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

// Rutas publicas
Route::post('auth/login', [AuthController::class, 'login'])->name('login');

// Rutas protegidas
Route::middleware('auth:api')->group(function() {
    Route::get('logout', [AuthController::class, 'logout']);
});

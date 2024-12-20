<?php

use Illuminate\Http\Request;
use Orion\Facades\Orion;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TipoCuentaController;
use App\Http\Controllers\Api\BancoController;
use App\Http\Controllers\Api\CuentaController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\TransaccionController;
use App\Http\Controllers\Api\FlujoCajaDiarioController;

// Rutas publicas
Route::post('login', [AuthController::class, 'login'])->name('login');

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function() {
    Orion::resource('tipo-cuentas', TipoCuentaController::class);
    Orion::resource('bancos', BancoController::class);
    Orion::resource('cuentas', CuentaController::class);
    Orion::resource('categorias', CategoriaController::class);
    Orion::resource('transacciones', TransaccionController::class);
    Orion::resource('flujos-caja-dia', FlujoCajaDiarioController::class);
    Route::get('flujo-caja/saldo-historico', [FlujoCajaDiarioController::class, 'getSaldoHistorico']);
    Route::post('flujo-caja/saldo-historico/{id}', [FlujoCajaDiarioController::class, 'updateSaldoHistorico']);
    Route::post('flujo-caja/diario', [FlujoCajaDiarioController::class, 'getFlujoCajaDiario']);
    Route::post('transacciones/total-by-date', [TransaccionController::class, 'getTotalByDate']);
    Route::get('logout', [AuthController::class, 'logout']);
});
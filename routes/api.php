<?php

use Illuminate\Http\Request;
use Orion\Facades\Orion;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\BancoController;
use App\Http\Controllers\CuentaBancariaController;
use App\Http\Controllers\FlujoCajaDiarioController;
use App\Http\Controllers\OperacionController;
use App\Http\Controllers\TipoCuentaController;
use App\Http\Controllers\TipoFlujoController;

Route::get('/user', function (Request $request) {
    return '$request->user()';
});

Route::group(['as' => 'api.'], function() {
    Orion::resource('/categorias', CategoriaController::class);
    Orion::resource('/bancos', BancoController::class);
    Orion::resource('/tipos_cuentas', TipoCuentaController::class);
    Orion::resource('/tipos_flujos', TipoFlujoController::class);
    Orion::resource('/cuentas_bancarias', CuentaBancariaController::class);
    Orion::resource('/operaciones', OperacionController::class);
    Orion::resource('/flujos_caja_diarios', FlujoCajaDiarioController::class);
});


<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\VehiculoController;
use App\Http\Controllers\Api\ServicioController;
use App\Http\Controllers\Api\ContratoController;
use App\Http\Controllers\Api\LoginController;

Route::post('login', [LoginController::class, 'store']);

Route::options('{all}', function () {
    return response()->json([], 200);
})->where('all', '.*');

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('categorias', CategoriaController::class);
    Route::apiResource('vehiculos', VehiculoController::class);
    Route::apiResource('servicios', ServicioController::class);
    Route::apiResource('contratos', ContratoController::class);

});
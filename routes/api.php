<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//IMPORTAR LA CLASE DEL CONTROLADOR
use App\Http\Controllers\MaquinaController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\ProduccionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// RUTAS PARA EL CONTROLADOR DE MAQUINAS
Route::apiResource('maquinas', MaquinaController::class);
// RUTAS PARA EL CONTROLADOR DE TAREAS
Route::apiResource('tareas', TareaController::class);
// RUTAS PARA EL CONTROLADOR DE PRODUCCION
Route::apiResource('produccion', ProduccionController::class);

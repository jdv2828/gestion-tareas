<?php

use App\Http\Controllers\Api\PrioridadController;
use App\Http\Controllers\Api\EtiquetaController;
use App\Http\Controllers\Api\TareaController;
use Illuminate\Support\Facades\Route;

// Tareas
Route::apiResource('tareas', TareaController::class);
Route::patch('tareas/{tarea}/estado', [TareaController::class, 'changeStatus'])
    ->name('tareas.changeStatus');

// Catálogos (solo metodos get para lectura)
Route::get('prioridades', [PrioridadController::class, 'index']);
Route::get('etiquetas', [EtiquetaController::class, 'index']);

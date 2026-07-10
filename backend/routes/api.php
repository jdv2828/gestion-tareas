<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EtiquetaController;
use App\Http\Controllers\Api\PrioridadController;
use App\Http\Controllers\Api\TareaController;
use Illuminate\Support\Facades\Route;

// Auth (sesiones web para SPA)
Route::post('/login', [AuthController::class, 'login'])->middleware('web');
Route::post('/logout', [AuthController::class, 'logout'])->middleware(['web', 'auth']);
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

// Tareas
Route::apiResource('tareas', TareaController::class)->middleware('auth:sanctum');
Route::patch('tareas/{tarea}/estado', [TareaController::class, 'changeStatus'])
    ->name('tareas.changeStatus')
    ->middleware('auth:sanctum');

// Catálogos (solo metodos get para lectura)
Route::get('prioridades', [PrioridadController::class, 'index'])->middleware('auth:sanctum');
Route::get('etiquetas', [EtiquetaController::class, 'index'])->middleware('auth:sanctum');

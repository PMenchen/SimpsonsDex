<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonajeController;

/*
|--------------------------------------------------------------------------
| Rutas de la API - SimpsonsDex
|--------------------------------------------------------------------------
|
| Aqui se definen todas las rutas de la API REST para gestionar
| los personajes de Los Simpsons.
|
| Prefijo: /api (configurado automaticamente por Laravel)
|
*/

// ============================================================================
// RUTAS DE PERSONAJES
// ============================================================================

// GET /api/personajes - Obtener todos los personajes
Route::get('/personajes', [PersonajeController::class, 'index']);

// GET /api/personajes/{id} - Obtener un personaje por ID
Route::get('/personajes/{id}', [PersonajeController::class, 'show']);

// POST /api/personajes - Crear un nuevo personaje
Route::post('/personajes', [PersonajeController::class, 'store']);

// PUT /api/personajes/{id} - Actualizar un personaje existente
Route::put('/personajes/{id}', [PersonajeController::class, 'update']);

// DELETE /api/personajes/{id} - Eliminar un personaje
Route::delete('/personajes/{id}', [PersonajeController::class, 'destroy']);

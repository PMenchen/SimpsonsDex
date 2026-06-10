<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonajeController;

/*
|--------------------------------------------------------------------------
| Rutas Web - SimpsonsDex (UT3)
|--------------------------------------------------------------------------
|
| Rutas para el formulario Blade de registro de personajes y endpoint raiz
| informativo de la API.
|
*/

Route::get('/', function () {
    return response()->json([
        'message' => 'SimpsonsDex API',
        'version' => '1.0.0',
        'endpoints' => [
            'personajes' => '/api/personajes'
        ]
    ]);
});

// GET - Muestra el formulario de registro de personaje (UT3)
Route::get('/personajes/crear', [PersonajeController::class, 'create'])->name('personajes.create');

// POST - Procesa el formulario de registro de personaje (UT3)
Route::post('/personajes', [PersonajeController::class, 'storeWeb'])->name('personajes.store');

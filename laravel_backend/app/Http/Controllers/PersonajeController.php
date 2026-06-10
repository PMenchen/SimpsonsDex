<?php

namespace App\Http\Controllers;

use App\Models\Personaje;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Controlador para gestionar Personajes de Los Simpsons.
 *
 * Proporciona operaciones CRUD completas para la entidad Personaje,
 * tanto via API REST (UT2/UT4/UT5) como via formulario web Blade (UT3).
 */
class PersonajeController extends Controller
{
    /**
     * Muestra el formulario web de registro de personaje (UT3).
     *
     * @return View Formulario Blade de creacion
     */
    public function create(): View
    {
        return view('personajes.create');
    }

    /**
     * Procesa el formulario web de registro de personaje (UT3).
     *
     * Valida los datos recibidos, guarda el personaje y redirige
     * a una vista de confirmacion mostrando los errores si los hubiera.
     *
     * @param Request $request Datos del formulario
     * @return RedirectResponse Redireccion con confirmacion o errores
     */
    public function storeWeb(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|min:3',
            'tipo' => 'required|string',
            'color_pelo' => 'required|integer',
            'trabajo' => 'required|string',
        ]);

        Personaje::create($validated);

        return redirect()
            ->route('personajes.create')
            ->with('success', 'Personaje registrado correctamente');
    }

    /**
     * Obtiene todos los personajes.
     *
     * Retorna la lista completa de personajes de Los Simpsons.
     *
     * @return JsonResponse Lista de personajes con codigo 200
     */
    public function index(): JsonResponse
    {
        $personajes = Personaje::get();

        return response()->json([
            'success' => true,
            'data' => $personajes,
            'message' => 'Listado de personajes obtenido correctamente'
        ]);
    }

    /**
     * Obtiene un personaje especifico por su ID.
     *
     * @param int $id ID del personaje a buscar
     * @return JsonResponse Personaje encontrado o error 404
     */
    public function show(int $id): JsonResponse
    {
        $personaje = Personaje::find($id);

        if (!$personaje) {
            return response()->json([
                'success' => false,
                'message' => 'Personaje no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $personaje,
            'message' => 'Personaje obtenido correctamente'
        ]);
    }

    /**
     * Crea un nuevo personaje.
     *
     * Valida los datos de entrada y crea un nuevo registro.
     *
     * @param Request $request Datos del nuevo personaje
     * @return JsonResponse Personaje creado con codigo 201
     */
    public function store(Request $request): JsonResponse
    {
        // Validacion de datos de entrada (UT3)
        $validated = $request->validate([
            'nombre' => 'required|string|min:3|max:255',
            'tipo' => 'required|string|max:100',
            'color_pelo' => 'required|integer',
            'trabajo' => 'required|string|max:100',
        ]);

        $personaje = Personaje::create($validated);

        return response()->json([
            'success' => true,
            'data' => $personaje,
            'message' => 'Personaje creado correctamente'
        ], 201);
    }

    /**
     * Actualiza un personaje existente.
     *
     * Permite actualizar uno o varios campos del personaje.
     * Usa 'sometimes' para permitir actualizaciones parciales.
     *
     * @param Request $request Datos a actualizar
     * @param int $id ID del personaje a actualizar
     * @return JsonResponse Personaje actualizado o error 404
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $personaje = Personaje::find($id);

        if (!$personaje) {
            return response()->json([
                'success' => false,
                'message' => 'Personaje no encontrado'
            ], 404);
        }

        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|min:3|max:255',
            'tipo' => 'sometimes|required|string|max:100',
            'color_pelo' => 'sometimes|required|integer',
            'trabajo' => 'sometimes|required|string|max:100',
        ]);

        $personaje->update($validated);

        return response()->json([
            'success' => true,
            'data' => $personaje,
            'message' => 'Personaje actualizado correctamente'
        ]);
    }

    /**
     * Elimina un personaje.
     *
     * @param int $id ID del personaje a eliminar
     * @return JsonResponse Confirmacion de eliminacion o error 404
     */
    public function destroy(int $id): JsonResponse
    {
        $personaje = Personaje::find($id);

        if (!$personaje) {
            return response()->json([
                'success' => false,
                'message' => 'Personaje no encontrado'
            ], 404);
        }

        $personaje->delete();

        return response()->json([
            'success' => true,
            'message' => 'Personaje eliminado correctamente'
        ]);
    }
}

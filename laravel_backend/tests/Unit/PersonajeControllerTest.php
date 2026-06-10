<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Personaje;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Pruebas unitarias para PersonajeController (SimpsonsDex)
 *
 * Verifica el correcto funcionamiento del controlador de personaje
 * incluyendo operaciones CRUD y validacion de datos.
 */
class PersonajeControllerTest extends TestCase
{
    use RefreshDatabase;

    // ============================================
    // TEST 1: Creacion de un Personaje
    // ============================================

    /**
     * Test: Deberia crear un personaje correctamente con datos validos
     */
    public function test_puede_crear_un_personaje_con_datos_validos(): void
    {
        $personajeData = [
            'nombre' => 'Homer Simpson',
            'tipo' => 'Familiar',
            'color_pelo' => 1,
            'trabajo' => 'Central Nuclear',
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Personaje creado correctamente'
            ])
            ->assertJsonPath('data.nombre', 'Homer Simpson')
            ->assertJsonPath('data.tipo', 'Familiar')
            ->assertJsonPath('data.color_pelo', 1)
            ->assertJsonPath('data.trabajo', 'Central Nuclear');

        $this->assertDatabaseHas('personaje', [
            'nombre' => 'Homer Simpson',
            'tipo' => 'Familiar',
            'color_pelo' => 1,
            'trabajo' => 'Central Nuclear',
        ]);
    }

    // ============================================
    // TEST 2: Actualizacion de datos
    // ============================================

    /**
     * Test: Deberia actualizar un personaje existente
     */
    public function test_puede_actualizar_un_personaje(): void
    {
        $personaje = Personaje::factory()->create([
            'nombre' => 'Marge Simpson',
            'tipo' => 'Familiar',
            'color_pelo' => 2,
        ]);

        $updateData = [
            'trabajo' => 'Ama de casa',
            'color_pelo' => 5,
        ];

        $response = $this->putJson("/api/personajes/{$personaje->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Personaje actualizado correctamente'
            ])
            ->assertJsonPath('data.color_pelo', 5)
            ->assertJsonPath('data.trabajo', 'Ama de casa');

        $this->assertDatabaseHas('personaje', [
            'id' => $personaje->id,
            'tipo' => 'Familiar',
            'trabajo' => 'Ama de casa',
            'color_pelo' => 5,
        ]);
    }

    /**
     * Test: Deberia actualizar parcialmente un personaje
     */
    public function test_puede_actualizar_parcialmente_un_personaje(): void
    {
        $personaje = Personaje::factory()->create([
            'nombre' => 'Ned Flanders',
            'tipo' => 'Vecino',
            'trabajo' => 'Leftorium',
            'color_pelo' => 4,
        ]);

        // Solo actualizamos el color de pelo
        $response = $this->putJson("/api/personajes/{$personaje->id}", [
            'color_pelo' => 8,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.color_pelo', 8)
            ->assertJsonPath('data.nombre', 'Ned Flanders') // Nombre no cambia
            ->assertJsonPath('data.tipo', 'Vecino');         // Tipo no cambia
    }

    /**
     * Test: Deberia retornar 404 al actualizar personaje inexistente
     */
    public function test_retorna_404_al_actualizar_personaje_inexistente(): void
    {
        $response = $this->putJson('/api/personajes/9999', [
            'color_pelo' => 5,
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Personaje no encontrado'
            ]);
    }

    // ============================================
    // TEST 3: Eliminacion de registros
    // ============================================

    /**
     * Test: Deberia eliminar un personaje existente
     */
    public function test_puede_eliminar_un_personaje(): void
    {
        $personaje = Personaje::factory()->create();

        $response = $this->deleteJson("/api/personajes/{$personaje->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Personaje eliminado correctamente'
            ]);

        $this->assertDatabaseMissing('personaje', [
            'id' => $personaje->id,
        ]);
    }

    /**
     * Test: Deberia retornar 404 al eliminar personaje inexistente
     */
    public function test_retorna_404_al_eliminar_personaje_inexistente(): void
    {
        $response = $this->deleteJson('/api/personajes/9999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Personaje no encontrado'
            ]);
    }

    // ============================================
    // TEST 4: Validacion de datos
    // ============================================

    /**
     * Test: Deberia fallar al crear personaje sin nombre
     */
    public function test_falla_al_crear_personaje_sin_nombre(): void
    {
        $personajeData = [
            'tipo' => 'Amigo',
            'color_pelo' => 1,
            'trabajo' => 'Taberna de Moe',
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nombre']);
    }

    /**
     * Test: Deberia fallar al crear personaje con nombre demasiado corto
     */
    public function test_falla_al_crear_personaje_con_nombre_corto(): void
    {
        $personajeData = [
            'nombre' => 'Ho',
            'tipo' => 'Familiar',
            'color_pelo' => 1,
            'trabajo' => 'Central Nuclear',
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nombre']);
    }

    /**
     * Test: Deberia fallar al crear personaje sin tipo
     */
    public function test_falla_al_crear_personaje_sin_tipo(): void
    {
        $personajeData = [
            'nombre' => 'Milhouse',
            'color_pelo' => 6,
            'trabajo' => 'Estudiante',
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['tipo']);
    }

    /**
     * Test: Deberia fallar al crear personaje sin color de pelo
     */
    public function test_falla_al_crear_personaje_sin_color_pelo(): void
    {
        $personajeData = [
            'nombre' => 'Krusty',
            'tipo' => 'Amigo',
            'trabajo' => 'Payaso',
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['color_pelo']);
    }

    /**
     * Test: Deberia fallar al crear personaje con color de pelo no numerico
     */
    public function test_falla_al_crear_personaje_con_color_pelo_no_numerico(): void
    {
        $personajeData = [
            'nombre' => 'Apu',
            'tipo' => 'Vecino',
            'color_pelo' => 'negro',
            'trabajo' => 'Badulaque',
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['color_pelo']);
    }

    /**
     * Test: Deberia fallar al crear personaje sin trabajo
     */
    public function test_falla_al_crear_personaje_sin_trabajo(): void
    {
        $personajeData = [
            'nombre' => 'Barney',
            'tipo' => 'Amigo',
            'color_pelo' => 2,
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['trabajo']);
    }
}

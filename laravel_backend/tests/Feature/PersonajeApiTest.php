<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Personaje;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Pruebas de integracion para la API de Personaje (Los Simpsons)
 *
 * Verifica el correcto funcionamiento de los endpoints REST,
 * incluyendo codigos de estado HTTP y estructura JSON de respuestas.
 */
class PersonajeApiTest extends TestCase
{
    use RefreshDatabase;

    // ============================================
    // TEST: Endpoint GET /api/personajes
    // ============================================

    /**
     * Test: GET /api/personajes retorna codigo 200
     */
    public function test_get_personajes_retorna_200(): void
    {
        $response = $this->getJson('/api/personajes');

        $response->assertStatus(200);
    }

    /**
     * Test: GET /api/personajes retorna estructura JSON correcta
     */
    public function test_get_personajes_retorna_estructura_json_correcta(): void
    {
        Personaje::factory()->count(3)->create();

        $response = $this->getJson('/api/personajes');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'id',
                        'nombre',
                        'tipo',
                        'color_pelo',
                        'trabajo',
                    ]
                ],
                'message'
            ])
            ->assertJson([
                'success' => true,
            ]);
    }

    /**
     * Test: GET /api/personajes retorna lista vacia cuando no hay datos
     */
    public function test_get_personajes_retorna_lista_vacia_sin_datos(): void
    {
        $response = $this->getJson('/api/personajes');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [],
            ]);
    }

    /**
     * Test: GET /api/personajes retorna los Personaje correctos
     */
    public function test_get_personajes_retorna_personaje_correctos(): void
    {
        Personaje::factory()->create([
            'nombre' => 'Homer Simpson',
            'tipo' => 'Familiar',
            'color_pelo' => 0,
            'trabajo' => 'Inspector de seguridad',
        ]);

        $response = $this->getJson('/api/personajes');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.nombre', 'Homer Simpson')
            ->assertJsonPath('data.0.tipo', 'Familiar')
            ->assertJsonPath('data.0.color_pelo', 0)
            ->assertJsonPath('data.0.trabajo', 'Inspector de seguridad');
    }

    // ============================================
    // TEST: Endpoint GET /api/personajes/{id}
    // ============================================

    /**
     * Test: GET /api/personajes/{id} retorna un Personaje especifico
     */
    public function test_get_personaje_por_id_retorna_200(): void
    {
        $personaje = Personaje::factory()->create();

        $response = $this->getJson("/api/personajes/{$personaje->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonPath('data.id', $personaje->id);
    }

    /**
     * Test: GET /api/personajes/{id} retorna 404 para ID inexistente
     */
    public function test_get_personaje_inexistente_retorna_404(): void
    {
        $response = $this->getJson('/api/personajes/9999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Personaje no encontrado',
            ]);
    }

    // ============================================
    // TEST: Endpoint POST /api/personajes
    // ============================================

    /**
     * Test: POST /api/personajes crea un Personaje correctamente
     */
    public function test_post_personaje_crea_correctamente(): void
    {
        $personajeData = [
            'nombre' => 'Ned Flanders',
            'tipo' => 'Vecino',
            'color_pelo' => 2,
            'trabajo' => 'Tienda El Zurdo',
        ];

        $response = $this->postJson('/api/personajes', $personajeData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Personaje creado correctamente',
            ])
            ->assertJsonPath('data.nombre', 'Ned Flanders');
    }

    /**
     * Test: POST /api/personajes con datos invalidos retorna 422
     */
    public function test_post_personaje_invalido_retorna_422(): void
    {
        $response = $this->postJson('/api/personajes', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nombre', 'tipo', 'color_pelo', 'trabajo']);
    }

    /**
     * Test: POST /api/personajes con nombre demasiado corto retorna 422
     */
    public function test_post_personaje_nombre_corto_retorna_422(): void
    {
        $response = $this->postJson('/api/personajes', [
            'nombre' => 'Ab',
            'tipo' => 'Familiar',
            'color_pelo' => 1,
            'trabajo' => 'Estudiante',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nombre']);
    }

    // ============================================
    // TEST: Endpoint PUT /api/personajes/{id}
    // ============================================

    /**
     * Test: PUT /api/personajes/{id} actualiza correctamente
     */
    public function test_put_personaje_actualiza_correctamente(): void
    {
        $personaje = Personaje::factory()->create(['trabajo' => 'Estudiante']);

        $response = $this->putJson("/api/personajes/{$personaje->id}", [
            'trabajo' => 'Central Nuclear',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Personaje actualizado correctamente',
            ])
            ->assertJsonPath('data.trabajo', 'Central Nuclear');
    }

    // ============================================
    // TEST: Endpoint DELETE /api/personajes/{id}
    // ============================================

    /**
     * Test: DELETE /api/personajes/{id} elimina correctamente
     */
    public function test_delete_personaje_elimina_correctamente(): void
    {
        $personaje = Personaje::factory()->create();

        $response = $this->deleteJson("/api/personajes/{$personaje->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Personaje eliminado correctamente',
            ]);

        $this->assertDatabaseMissing('personaje', ['id' => $personaje->id]);
    }

    // ============================================
    // TEST: Flujo completo CRUD
    // ============================================

    /**
     * Test: Flujo completo de creacion, lectura, actualizacion y eliminacion
     */
    public function test_flujo_crud_completo(): void
    {
        // CREATE
        $createResponse = $this->postJson('/api/personajes', [
            'nombre' => 'Moe Szyslak',
            'tipo' => 'Amigo',
            'color_pelo' => 1,
            'trabajo' => 'Taberna de Moe',
        ]);
        $createResponse->assertStatus(201);
        $personajeId = $createResponse->json('data.id');

        // READ
        $readResponse = $this->getJson("/api/personajes/{$personajeId}");
        $readResponse->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Moe Szyslak');

        // UPDATE
        $updateResponse = $this->putJson("/api/personajes/{$personajeId}", [
            'trabajo' => 'Cantinero jefe',
        ]);
        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.trabajo', 'Cantinero jefe');

        // DELETE
        $deleteResponse = $this->deleteJson("/api/personajes/{$personajeId}");
        $deleteResponse->assertStatus(200);

        // VERIFY DELETION
        $verifyResponse = $this->getJson("/api/personajes/{$personajeId}");
        $verifyResponse->assertStatus(404);
    }
}

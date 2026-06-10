<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Personaje;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Pruebas unitarias para el modelo Personaje (Los Simpsons)
 *
 * Verifica los atributos fillable, los casts y el comportamiento del modelo.
 */
class PersonajeModelTest extends TestCase
{
    use RefreshDatabase;

    // ============================================
    // TEST 1: Creacion del modelo
    // ============================================

    /**
     * Test: Deberia crear un Personaje usando factory
     */
    public function test_puede_crear_personaje_con_factory(): void
    {
        $personaje = Personaje::factory()->create();

        $this->assertInstanceOf(Personaje::class, $personaje);
        $this->assertDatabaseHas('personaje', [
            'id' => $personaje->id,
        ]);
    }

    /**
     * Test: Deberia crear un Personaje con atributos especificos
     */
    public function test_puede_crear_personaje_con_atributos(): void
    {
        $personaje = Personaje::factory()->create([
            'nombre' => 'Homer Simpson',
            'tipo' => 'Familiar',
            'color_pelo' => 0,
            'trabajo' => 'Inspector de seguridad',
        ]);

        $this->assertEquals('Homer Simpson', $personaje->nombre);
        $this->assertEquals('Familiar', $personaje->tipo);
        $this->assertEquals(0, $personaje->color_pelo);
        $this->assertEquals('Inspector de seguridad', $personaje->trabajo);
    }

    /**
     * Test: Deberia tener los campos fillable correctos
     */
    public function test_tiene_campos_fillable_correctos(): void
    {
        $personaje = new Personaje();
        $fillable = $personaje->getFillable();

        $this->assertContains('nombre', $fillable);
        $this->assertContains('tipo', $fillable);
        $this->assertContains('color_pelo', $fillable);
        $this->assertContains('trabajo', $fillable);
    }

    /**
     * Test: El campo color_pelo deberia castearse a entero
     */
    public function test_color_pelo_se_castea_a_entero(): void
    {
        $personaje = Personaje::factory()->create([
            'color_pelo' => '3',
        ]);

        $this->assertIsInt($personaje->fresh()->color_pelo);
        $this->assertSame(3, $personaje->fresh()->color_pelo);
    }

    // ============================================
    // TEST 2: Actualizacion del modelo
    // ============================================

    /**
     * Test: Deberia actualizar atributos del Personaje
     */
    public function test_puede_actualizar_atributos(): void
    {
        $personaje = Personaje::factory()->create([
            'trabajo' => 'Estudiante',
        ]);

        $personaje->update(['trabajo' => 'Central Nuclear']);

        $this->assertEquals('Central Nuclear', $personaje->fresh()->trabajo);
    }

    // ============================================
    // TEST 3: Eliminacion del modelo
    // ============================================

    /**
     * Test: Deberia eliminar un Personaje
     */
    public function test_puede_eliminar_personaje(): void
    {
        $personaje = Personaje::factory()->create();
        $personajeId = $personaje->id;

        $personaje->delete();

        $this->assertDatabaseMissing('personaje', [
            'id' => $personajeId,
        ]);
    }

    // ============================================
    // TEST 4: Consultas del modelo
    // ============================================

    /**
     * Test: Deberia obtener todos los Personaje
     */
    public function test_puede_obtener_todos_los_personaje(): void
    {
        Personaje::factory()->count(5)->create();

        $personajes = Personaje::all();

        $this->assertCount(5, $personajes);
    }

    /**
     * Test: Deberia encontrar Personaje por ID
     */
    public function test_puede_encontrar_personaje_por_id(): void
    {
        $personaje = Personaje::factory()->create([
            'nombre' => 'Lisa Simpson',
        ]);

        $found = Personaje::find($personaje->id);

        $this->assertNotNull($found);
        $this->assertEquals('Lisa Simpson', $found->nombre);
    }

    /**
     * Test: Deberia filtrar Personaje por tipo
     */
    public function test_puede_filtrar_por_tipo(): void
    {
        Personaje::factory()->create(['tipo' => 'Familiar']);
        Personaje::factory()->create(['tipo' => 'Familiar']);
        Personaje::factory()->create(['tipo' => 'Amigo']);

        $personajesFamiliar = Personaje::where('tipo', 'Familiar')->get();

        $this->assertCount(2, $personajesFamiliar);
    }

    // ============================================
    // TEST 5: Estados de la Factory
    // ============================================

    /**
     * Test: Factory con estado tipoFamiliar
     */
    public function test_factory_estado_tipo_familiar(): void
    {
        $personaje = Personaje::factory()->tipoFamiliar()->create();

        $this->assertEquals('Familiar', $personaje->tipo);
        $this->assertEquals('Ama de casa', $personaje->trabajo);
    }

    /**
     * Test: Factory con estado tipoAmigo
     */
    public function test_factory_estado_tipo_amigo(): void
    {
        $personaje = Personaje::factory()->tipoAmigo()->create();

        $this->assertEquals('Amigo', $personaje->tipo);
        $this->assertEquals('Taberna de Moe', $personaje->trabajo);
    }

    /**
     * Test: Factory con estado tipoJefe
     */
    public function test_factory_estado_tipo_jefe(): void
    {
        $personaje = Personaje::factory()->tipoJefe()->create();

        $this->assertEquals('Jefe', $personaje->tipo);
        $this->assertEquals('Central Nuclear', $personaje->trabajo);
    }
}

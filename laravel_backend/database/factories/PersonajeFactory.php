<?php

namespace Database\Factories;

use App\Models\Personaje;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para generar datos de prueba de Personaje (Los Simpsons)
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Personaje>
 */
class PersonajeFactory extends Factory
{
    /**
     * El nombre del modelo correspondiente a la factory.
     *
     * @var string
     */
    protected $model = Personaje::class;

    /**
     * Define el estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tipos = ['Familiar', 'Amigo', 'Jefe', 'Vecino'];
        $trabajos = [
            'Central Nuclear', 'Taberna de Moe', 'Escuela de Springfield',
            'Ama de casa', 'Estudiante', 'Comisaria', 'Iglesia'
        ];

        return [
            'nombre' => $this->faker->unique()->randomElement([
                'Homer', 'Marge', 'Bart', 'Lisa', 'Maggie',
                'Ned Flanders', 'Moe', 'Barney', 'Krusty', 'Milhouse',
                'Nelson', 'Skinner', 'Burns', 'Smithers', 'Apu'
            ]),
            'tipo' => $this->faker->randomElement($tipos),
            'color_pelo' => $this->faker->numberBetween(1, 10),
            'trabajo' => $this->faker->randomElement($trabajos),
        ];
    }

    /**
     * Indica que el personaje es de tipo Familiar.
     */
    public function tipoFamiliar(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo' => 'Familiar',
            'trabajo' => 'Ama de casa',
        ]);
    }

    /**
     * Indica que el personaje es de tipo Amigo.
     */
    public function tipoAmigo(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo' => 'Amigo',
            'trabajo' => 'Taberna de Moe',
        ]);
    }

    /**
     * Indica que el personaje es de tipo Jefe.
     */
    public function tipoJefe(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo' => 'Jefe',
            'trabajo' => 'Central Nuclear',
        ]);
    }
}

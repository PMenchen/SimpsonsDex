<?php

namespace Database\Seeders;

use App\Models\Personaje;
use Illuminate\Database\Seeder;

class PersonajeSeeder extends Seeder
{
    /**
     * Poblar la tabla de personajes de Los Simpsons
     */
    public function run(): void
    {
        $personajes = [
            ['nombre' => 'Homer Simpson', 'tipo' => 'Familiar', 'color_pelo' => 1, 'trabajo' => 'Inspector de seguridad en la Central Nuclear'],
            ['nombre' => 'Marge Simpson', 'tipo' => 'Familiar', 'color_pelo' => 2, 'trabajo' => 'Ama de casa'],
            ['nombre' => 'Bart Simpson', 'tipo' => 'Familiar', 'color_pelo' => 3, 'trabajo' => 'Estudiante'],
            ['nombre' => 'Lisa Simpson', 'tipo' => 'Familiar', 'color_pelo' => 3, 'trabajo' => 'Estudiante'],
            ['nombre' => 'Ned Flanders', 'tipo' => 'Vecino', 'color_pelo' => 4, 'trabajo' => 'Dueño del Leftorium'],
            ['nombre' => 'Moe Szyslak', 'tipo' => 'Amigo', 'color_pelo' => 1, 'trabajo' => 'Tabernero'],
            ['nombre' => 'Montgomery Burns', 'tipo' => 'Jefe', 'color_pelo' => 5, 'trabajo' => 'Dueño de la Central Nuclear'],
        ];

        foreach ($personajes as $personaje) {
            Personaje::create([
                'nombre' => $personaje['nombre'],
                'tipo' => $personaje['tipo'],
                'color_pelo' => $personaje['color_pelo'],
                'trabajo' => $personaje['trabajo'],
            ]);
        }
    }
}

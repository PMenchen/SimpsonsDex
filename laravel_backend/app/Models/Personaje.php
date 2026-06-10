<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Personaje
 *
 * Representa un personaje del universo de Los Simpsons con sus caracteristicas.
 */
class Personaje extends Model
{
    use HasFactory;

    /**
     * Campos que se pueden asignar masivamente.
     *
     * @var array<string>
     */
    protected $fillable = [
        'nombre',       // Nombre del personaje (Homer, Marge, ...)
        'tipo',         // Tipo de personaje (Familiar, Amigo, Jefe, Vecino...)
        'color_pelo',   // Color de pelo del personaje (codigo entero)
        'trabajo',      // Trabajo u ocupacion del personaje
    ];

    /**
     * Nombre de la tabla en la base de datos.
     *
     * @var string
     */
    protected $table = 'personaje';
}

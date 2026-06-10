import { Component, Input, Output, EventEmitter, ViewEncapsulation } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Personaje } from '../../../core/models/personaje.model';

/**
 * Componente que representa una tarjeta individual de personaje de Los Simpsons
 * Muestra la informacion y permite eliminarlo
 */
@Component({
  selector: 'app-personaje-item',
  standalone: true,
  imports: [CommonModule],
  templateUrl: './personaje-item.component.html',
  styleUrls: ['./personaje-item.component.css'],
  encapsulation: ViewEncapsulation.None
})
export class PersonajeItemComponent {
  /** Datos del personaje a mostrar */
  @Input() personaje!: Personaje;

  /** Evento emitido cuando se elimina el personaje */
  @Output() eliminar = new EventEmitter<number>();

  /**
   * Emite el evento de eliminacion con el ID del personaje
   */
  onEliminar(): void {
    this.eliminar.emit(this.personaje.id);
  }

  /**
   * Obtiene el color asociado al tipo de personaje
   * @returns Codigo hexadecimal del color
   */
  getTipoColor(): string {
    const tipoLower = this.personaje.tipo.toLowerCase();

    // Mapa de colores por tipo de personaje de Los Simpsons
    const colorMap: { [key: string]: string } = {
      'familiar': '#f5b800',
      'amigo': '#3cb44b',
      'jefe': '#c0392b',
      'vecino': '#2980b9'
    };

    // Busca el tipo en el mapa (soporta variantes con y sin acentos)
    for (const [tipo, color] of Object.entries(colorMap)) {
      if (tipoLower.includes(tipo)) {
        return color;
      }
    }
    // Color por defecto si no se encuentra el tipo
    return '#68A090';
  }
}

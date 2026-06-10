import { Component, OnInit, ViewEncapsulation } from '@angular/core';
import { CommonModule } from '@angular/common';
import { PersonajeService } from '../../../core/services/personaje.service';
import { Personaje } from '../../../core/models/personaje.model';
import { Observable } from 'rxjs';
import { PersonajeItemComponent } from '../personaje-item/personaje-item.component';
import { NuevoPersonajeComponent } from '../nuevo-personaje/nuevo-personaje.component';

/**
 * Componente principal de la SimpsonsDex
 * Muestra la lista completa de personajes de Los Simpsons y gestiona el modal de creacion
 */
@Component({
  selector: 'app-simpsons-dex-page',
  standalone: true,
  imports: [CommonModule, PersonajeItemComponent, NuevoPersonajeComponent],
  templateUrl: './simpsons-dex-page.component.html',
  styleUrls: ['./simpsons-dex-page.component.css'],
  encapsulation: ViewEncapsulation.None
})
export class SimpsonsDexPageComponent implements OnInit {
  /** Observable que contiene la lista de personajes */
  personajes$!: Observable<Personaje[]>;

  /** Controla la visibilidad del modal de nuevo personaje */
  mostrarModal = false;

  constructor(private personajeService: PersonajeService) {}

  /**
   * Inicializa el componente obteniendo la lista de personajes
   */
  ngOnInit(): void {
    this.personajes$ = this.personajeService.getPersonajes();
  }

  /**
   * Abre el modal para agregar un nuevo personaje
   */
  abrirModal(): void {
    this.mostrarModal = true;
  }

  /**
   * Cierra el modal de nuevo personaje
   */
  cerrarModal(): void {
    this.mostrarModal = false;

    // Recargar la lista despues de cerrar el modal (por si se creo un personaje)
    this.personajes$ = this.personajeService.getPersonajes();
  }

  /**
   * Elimina un personaje despues de confirmar la accion
   * @param id - ID del personaje a eliminar
   */
  eliminarPersonaje(id: number): void {
    if (confirm('¿Estás seguro de que quieres eliminar este personaje?')) {
      // Nos suscribimos al observable para conectar con Laravel y que se refleje el cambio
      this.personajeService.deletePersonaje(id).subscribe({
        next: () => {
          console.log('Personaje eliminado');
          // Recargamos la lista
          this.personajes$ = this.personajeService.getPersonajes();
        },
        error: (error) => {
          console.error('Error al eliminar:', error);
        }
      });
    }
  }
}

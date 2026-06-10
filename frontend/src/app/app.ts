import { Component, signal } from '@angular/core';
import { RouterOutlet } from '@angular/router';

/**
 * Componente raíz de la aplicación SimpsonsDex.
 *
 * Actúa como contenedor principal y renderiza las rutas mediante
 * el <router-outlet />.
 */
@Component({
  selector: 'app-root',
  imports: [RouterOutlet],
  templateUrl: './app.html',
  styleUrl: './app.css'
})
export class App {
  /** Título de la aplicación. */
  protected readonly title = signal('SimpsonsDex');
}

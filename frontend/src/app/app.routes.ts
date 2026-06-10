import { Routes } from '@angular/router';
import { SimpsonsDexPageComponent } from './features/simpson/simpsons-dex-page/simpsons-dex-page.component';

/**
 * Configuración de rutas de la aplicación SimpsonsDex.
 *
 * - Ruta raíz: muestra la colección de personajes (SimpsonsDexPageComponent).
 * - Cualquier ruta no reconocida redirige a la raíz.
 */
export const routes: Routes = [
  { path: '', component: SimpsonsDexPageComponent, title: 'SimpsonsDex - Colección de Personajes' },
  { path: '**', redirectTo: '' }
];

/**
 * Interfaz que define la estructura de un Personaje de Los Simpsons
 * @interface Personaje
 */
export interface Personaje {
  /** Identificador único del Personaje */
  id: number;

  /** Nombre del Personaje (Homer, Marge, Bart...) */
  nombre: string;

  /** Tipo de personaje (Familiar, Amigo, Jefe, Vecino...) */
  tipo: string;

  /** Color de pelo del personaje (codigo numerico) */
  color_pelo: number;

  /** Trabajo u ocupacion del personaje */
  trabajo: string;
}

/**
 * Interfaz para crear un nuevo Personaje
 * Omite campos generados automaticamente
 */
export type CreatePersonajeDto = Omit<Personaje, 'id'>;

/**
 * Interfaz para actualizar un Personaje existente
 * Todos los campos son opcionales
 */
export type UpdatePersonajeDto = Partial<CreatePersonajeDto>;

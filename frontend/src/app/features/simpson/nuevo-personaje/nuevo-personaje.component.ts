import { Component, Output, EventEmitter, OnInit, ViewEncapsulation } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { PersonajeService } from '../../../core/services/personaje.service';

/**
 * Componente modal para crear un nuevo personaje de Los Simpsons
 * Gestiona el formulario de creacion con validaciones
 */
@Component({
  selector: 'app-nuevo-personaje',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule],
  templateUrl: './nuevo-personaje.component.html',
  styleUrls: ['./nuevo-personaje.component.css'],
  encapsulation: ViewEncapsulation.None
})
export class NuevoPersonajeComponent implements OnInit {
  /** Evento emitido cuando se cierra el modal */
  @Output() cerrar = new EventEmitter<void>();

  /** Formulario reactivo para el nuevo personaje */
  personajeForm!: FormGroup;

  /** Indica si el formulario ha sido enviado para mostrar validaciones */
  enviado = false;

  /** Lista de tipos de personaje disponibles */
  tipos = [
    'Familiar',
    'Amigo',
    'Jefe',
    'Vecino'
  ];

  constructor(
    private fb: FormBuilder,
    private personajeService: PersonajeService
  ) {}

  /**
   * Inicializa el formulario con validaciones
   */
  ngOnInit(): void {
    this.personajeForm = this.fb.group({
      nombre: ['', [Validators.required, Validators.minLength(3)]],
      tipo: ['', Validators.required],
      color_pelo: [0, [Validators.required, Validators.min(0)]],
      trabajo: ['', [Validators.required, Validators.minLength(3)]]
    });
  }

  /**
   * Getter para acceder facilmente a los controles del formulario
   */
  get f() {
    return this.personajeForm.controls;
  }

  /**
   * Maneja el envio del formulario
   * Valida los datos y crea el nuevo personaje
   */
  onSubmit(): void {
    this.enviado = true;

    // Verifica que el formulario sea valido
    if (this.personajeForm.invalid) {
      return;
    }

    // Agrega el personaje al servicio
    this.personajeService.createPersonaje(this.personajeForm.value).subscribe({
      next: (personaje) => {
        console.log('Personaje creado: ', personaje);
        this.cerrarModal();
      },
      error: (error) => {
        console.error('Error al crear personaje:', error);
      }
    });
  }

  /**
   * Cierra el modal y emite el evento
   */
  cerrarModal(): void {
    this.cerrar.emit();
  }

  /**
   * Cierra el modal al hacer clic en el fondo (backdrop)
   * @param event - Evento del mouse
   */
  onBackdropClick(event: MouseEvent): void {
    if (event.target === event.currentTarget) {
      this.cerrarModal();
    }
  }
}

import { ComponentFixture, TestBed } from '@angular/core/testing';
import { ReactiveFormsModule } from '@angular/forms';
import { of, throwError } from 'rxjs';

import { NuevoPersonajeComponent } from './nuevo-personaje.component';
import { PersonajeService } from '../../../core/services/personaje.service';
import { Personaje } from '../../../core/models/personaje.model';

/**
 * Tests del componente NuevoPersonajeComponent.
 *
 * Valida la creacion del formulario reactivo, las reglas de validacion
 * (UT3: nombre min 3, tipo/color_pelo/trabajo obligatorios) y el flujo
 * de envio que invoca PersonajeService.createPersonaje (UT4).
 */
describe('NuevoPersonajeComponent', () => {
  let component: NuevoPersonajeComponent;
  let fixture: ComponentFixture<NuevoPersonajeComponent>;
  let personajeServiceSpy: jasmine.SpyObj<PersonajeService>;

  const personajeCreado: Personaje = {
    id: 1,
    nombre: 'Homer Simpson',
    tipo: 'Familiar',
    color_pelo: 0,
    trabajo: 'Inspector de seguridad'
  };

  beforeEach(async () => {
    personajeServiceSpy = jasmine.createSpyObj('PersonajeService', ['createPersonaje']);

    await TestBed.configureTestingModule({
      imports: [NuevoPersonajeComponent, ReactiveFormsModule],
      providers: [
        { provide: PersonajeService, useValue: personajeServiceSpy }
      ]
    }).compileComponents();

    fixture = TestBed.createComponent(NuevoPersonajeComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('deberia crearse correctamente', () => {
    expect(component).toBeTruthy();
  });

  it('deberia inicializar el formulario con los controles esperados', () => {
    expect(component.personajeForm.contains('nombre')).toBeTrue();
    expect(component.personajeForm.contains('tipo')).toBeTrue();
    expect(component.personajeForm.contains('color_pelo')).toBeTrue();
    expect(component.personajeForm.contains('trabajo')).toBeTrue();
  });

  it('deberia ser invalido cuando esta vacio', () => {
    expect(component.personajeForm.valid).toBeFalse();
  });

  it('deberia marcar nombre como invalido si tiene menos de 3 caracteres', () => {
    const nombre = component.personajeForm.controls['nombre'];
    nombre.setValue('Ab');
    expect(nombre.valid).toBeFalse();
    expect(nombre.errors?.['minlength']).toBeTruthy();
  });

  it('deberia requerir el campo tipo', () => {
    const tipo = component.personajeForm.controls['tipo'];
    tipo.setValue('');
    expect(tipo.valid).toBeFalse();
    expect(tipo.errors?.['required']).toBeTruthy();
  });

  it('deberia requerir el campo trabajo', () => {
    const trabajo = component.personajeForm.controls['trabajo'];
    trabajo.setValue('');
    expect(trabajo.valid).toBeFalse();
    expect(trabajo.errors?.['required']).toBeTruthy();
  });

  it('deberia ser valido con datos correctos', () => {
    component.personajeForm.setValue({
      nombre: 'Homer Simpson',
      tipo: 'Familiar',
      color_pelo: 0,
      trabajo: 'Inspector de seguridad'
    });
    expect(component.personajeForm.valid).toBeTrue();
  });

  it('no deberia llamar al servicio si el formulario es invalido', () => {
    component.onSubmit();
    expect(personajeServiceSpy.createPersonaje).not.toHaveBeenCalled();
    expect(component.enviado).toBeTrue();
  });

  it('deberia llamar a createPersonaje y emitir cierre al enviar datos validos', () => {
    personajeServiceSpy.createPersonaje.and.returnValue(of(personajeCreado));
    spyOn(component.cerrar, 'emit');

    component.personajeForm.setValue({
      nombre: 'Homer Simpson',
      tipo: 'Familiar',
      color_pelo: 0,
      trabajo: 'Inspector de seguridad'
    });
    component.onSubmit();

    expect(personajeServiceSpy.createPersonaje).toHaveBeenCalledWith(
      jasmine.objectContaining({ nombre: 'Homer Simpson', trabajo: 'Inspector de seguridad' })
    );
    expect(component.cerrar.emit).toHaveBeenCalled();
  });

  it('no deberia cerrar el modal si el servicio devuelve error', () => {
    personajeServiceSpy.createPersonaje.and.returnValue(
      throwError(() => new Error('Error de red'))
    );
    spyOn(component.cerrar, 'emit');

    component.personajeForm.setValue({
      nombre: 'Marge Simpson',
      tipo: 'Familiar',
      color_pelo: 5,
      trabajo: 'Ama de casa'
    });
    component.onSubmit();

    expect(personajeServiceSpy.createPersonaje).toHaveBeenCalled();
    expect(component.cerrar.emit).not.toHaveBeenCalled();
  });

  it('deberia emitir el evento cerrar al llamar cerrarModal', () => {
    spyOn(component.cerrar, 'emit');
    component.cerrarModal();
    expect(component.cerrar.emit).toHaveBeenCalled();
  });
});

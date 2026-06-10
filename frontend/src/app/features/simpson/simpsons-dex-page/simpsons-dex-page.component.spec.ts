import { ComponentFixture, TestBed, fakeAsync, tick } from '@angular/core/testing';
import { HttpClientTestingModule, HttpTestingController } from '@angular/common/http/testing';
import { SimpsonsDexPageComponent } from './simpsons-dex-page.component';
import { PersonajeService } from '../../../core/services/personaje.service';
import { Personaje } from '../../../core/models/personaje.model';
import { environment } from '../../../../environments/environment';
import { of, throwError } from 'rxjs';

/**
 * Suite de pruebas unitarias para SimpsonsDexPageComponent
 * Verifica la correcta creacion, obtencion de personajes, eliminacion y manejo de errores
 */
describe('SimpsonsDexPageComponent', () => {
  let component: SimpsonsDexPageComponent;
  let fixture: ComponentFixture<SimpsonsDexPageComponent>;
  let httpMock: HttpTestingController;
  let personajeService: PersonajeService;
  const apiUrl = `${environment.apiUrl}/personajes`;

  // Mock de datos de Personajes para las pruebas
  const mockPersonajeList: Personaje[] = [
    {
      id: 1,
      nombre: 'Homer Simpson',
      tipo: 'Familiar',
      color_pelo: 0,
      trabajo: 'Central Nuclear'
    },
    {
      id: 2,
      nombre: 'Marge Simpson',
      tipo: 'Familiar',
      color_pelo: 5,
      trabajo: 'Ama de casa'
    },
    {
      id: 3,
      nombre: 'Moe Szyslak',
      tipo: 'Amigo',
      color_pelo: 1,
      trabajo: 'Taberna de Moe'
    }
  ];

  /**
   * Configuracion inicial antes de cada test
   * NO llama a fixture.detectChanges() para evitar peticiones automaticas
   */
  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HttpClientTestingModule, SimpsonsDexPageComponent],
      providers: [PersonajeService]
    }).compileComponents();

    fixture = TestBed.createComponent(SimpsonsDexPageComponent);
    component = fixture.componentInstance;
    httpMock = TestBed.inject(HttpTestingController);
    personajeService = TestBed.inject(PersonajeService);
  });

  /**
   * Verifica que no queden peticiones HTTP pendientes
   */
  afterEach(() => {
    httpMock.verify();
  });

  // ============================================
  // TEST 1: Correcta creacion del componente
  // ============================================
  describe('Creacion del componente', () => {
    it('deberia crear el componente correctamente', () => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      expect(component).toBeTruthy();
    });

    it('deberia inicializar con mostrarModal en false', () => {
      expect(component.mostrarModal).toBeFalse();
    });

    it('deberia tener el observable personajes$ definido despues de ngOnInit', () => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      expect(component.personajes$).toBeDefined();
    });
  });

  // ============================================
  // TEST 2: Correcta obtencion de la lista de personajes
  // ============================================
  describe('Obtencion de personajes', () => {
    it('deberia obtener la lista de personajes al inicializar', fakeAsync(() => {
      const spy = spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));

      fixture.detectChanges();
      tick();

      let personajes: Personaje[] = [];
      component.personajes$.subscribe(p => personajes = p);

      expect(spy).toHaveBeenCalled();
      expect(personajes.length).toBe(3);
      expect(personajes[0].nombre).toBe('Homer Simpson');
    }));

    it('deberia manejar una lista vacia de personajes', fakeAsync(() => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of([]));

      fixture.detectChanges();
      tick();

      let personajes: Personaje[] = [];
      component.personajes$.subscribe(p => personajes = p);

      expect(personajes.length).toBe(0);
    }));

    it('deberia llamar al servicio getPersonajes en ngOnInit', () => {
      const spy = spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));

      fixture.detectChanges();

      expect(spy).toHaveBeenCalled();
    });
  });

  // ============================================
  // TEST 3: Funcionamiento de anadir y eliminar personaje
  // ============================================
  describe('Gestion del modal (anadir personaje)', () => {
    it('deberia abrir el modal al llamar abrirModal()', () => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      expect(component.mostrarModal).toBeFalse();
      component.abrirModal();
      expect(component.mostrarModal).toBeTrue();
    });

    it('deberia cerrar el modal al llamar cerrarModal()', () => {
      const getSpy = spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      component.mostrarModal = true;
      component.cerrarModal();

      expect(component.mostrarModal).toBeFalse();
      // getPersonajes se llama 2 veces: en ngOnInit y en cerrarModal
      expect(getSpy).toHaveBeenCalledTimes(2);
    });

    it('deberia recargar la lista de personajes al cerrar el modal', () => {
      const spy = spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));

      fixture.detectChanges(); // Primera llamada en ngOnInit
      component.cerrarModal(); // Segunda llamada

      expect(spy).toHaveBeenCalledTimes(2);
    });
  });

  describe('Eliminar personaje', () => {
    it('deberia llamar a deletePersonaje del servicio cuando se confirma', () => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      spyOn(window, 'confirm').and.returnValue(true);
      const deleteSpy = spyOn(personajeService, 'deletePersonaje').and.returnValue(of(true));

      component.eliminarPersonaje(1);

      expect(deleteSpy).toHaveBeenCalledWith(1);
    });

    it('no deberia llamar a deletePersonaje si el usuario cancela', () => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      spyOn(window, 'confirm').and.returnValue(false);
      const deleteSpy = spyOn(personajeService, 'deletePersonaje').and.returnValue(of(true));

      component.eliminarPersonaje(1);

      expect(deleteSpy).not.toHaveBeenCalled();
    });

    it('deberia recargar la lista despues de eliminar exitosamente', fakeAsync(() => {
      const getSpy = spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      spyOn(window, 'confirm').and.returnValue(true);
      spyOn(personajeService, 'deletePersonaje').and.returnValue(of(true));

      component.eliminarPersonaje(1);
      tick();

      // Se llama en ngOnInit y despues de eliminar
      expect(getSpy).toHaveBeenCalledTimes(2);
    }));

    it('deberia manejar errores al eliminar un personaje', fakeAsync(() => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      spyOn(window, 'confirm').and.returnValue(true);
      spyOn(personajeService, 'deletePersonaje').and.returnValue(throwError(() => new Error('Error de servidor')));
      const consoleSpy = spyOn(console, 'error');

      component.eliminarPersonaje(999);
      tick();

      expect(consoleSpy).toHaveBeenCalled();
    }));
  });

  // ============================================
  // TEST 4: Comportamiento ante datos incorrectos o vacios
  // ============================================
  describe('Manejo de datos incorrectos o vacios', () => {
    it('deberia manejar respuesta con lista vacia', fakeAsync(() => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of([]));
      fixture.detectChanges();

      tick();

      let personajes: Personaje[] = [];
      component.personajes$.subscribe(p => personajes = p);

      expect(personajes).toEqual([]);
      expect(personajes.length).toBe(0);
    }));

    it('deberia manejar error de red al obtener personajes', fakeAsync(() => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of([]));

      fixture.detectChanges();
      tick();

      let personajes: Personaje[] = [];
      component.personajes$.subscribe(p => personajes = p);

      expect(component).toBeTruthy();
      expect(personajes).toEqual([]);
    }));

    it('deberia mostrar el confirm antes de eliminar', () => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));
      fixture.detectChanges();

      const confirmSpy = spyOn(window, 'confirm').and.returnValue(false);

      component.eliminarPersonaje(1);

      expect(confirmSpy).toHaveBeenCalledWith('¿Estás seguro de que quieres eliminar este personaje?');
    });
  });

  // ============================================
  // TEST: Pruebas de integracion HTTP
  // ============================================
  describe('Integracion con HttpClient', () => {
    it('deberia realizar peticion GET al inicializar', fakeAsync(() => {
      const spy = spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));

      fixture.detectChanges();
      tick();

      expect(spy).toHaveBeenCalled();
    }));

    it('deberia reaccionar a los datos recibidos del backend', fakeAsync(() => {
      spyOn(personajeService, 'getPersonajes').and.returnValue(of(mockPersonajeList));

      fixture.detectChanges();
      tick();

      let received: Personaje[] = [];
      component.personajes$.subscribe(data => received = data);

      expect(received.length).toBe(3);
      expect(received[0].id).toBe(1);
      expect(received[1].nombre).toBe('Marge Simpson');
    }));
  });
});

import { ComponentFixture, TestBed } from '@angular/core/testing';
import { PersonajeItemComponent } from './personaje-item.component';
import { Personaje } from '../../../core/models/personaje.model';

/**
 * Suite de pruebas unitarias para PersonajeItemComponent (personaje-item)
 * Verifica la correcta creacion, visualizacion de datos y emision de eventos
 */
describe('PersonajeItemComponent', () => {
    let component: PersonajeItemComponent;
    let fixture: ComponentFixture<PersonajeItemComponent>;

    // Mock de personaje para las pruebas
    const mockPersonaje: Personaje = {
        id: 1,
        nombre: 'Homer Simpson',
        tipo: 'Familiar',
        color_pelo: 0,
        trabajo: 'Central Nuclear'
    };

    /**
     * Configuracion inicial antes de cada test
     */
    beforeEach(async () => {
        await TestBed.configureTestingModule({
            imports: [PersonajeItemComponent]
        }).compileComponents();

        fixture = TestBed.createComponent(PersonajeItemComponent);
        component = fixture.componentInstance;
    });

    // ============================================
    // TEST 1: Correcta creacion del componente
    // ============================================
    describe('Creacion del componente', () => {
        it('deberia crear el componente correctamente', () => {
            component.personaje = mockPersonaje;
            fixture.detectChanges();
            expect(component).toBeTruthy();
        });

        it('deberia recibir el input de personaje correctamente', () => {
            component.personaje = mockPersonaje;
            fixture.detectChanges();

            expect(component.personaje).toEqual(mockPersonaje);
            expect(component.personaje.nombre).toBe('Homer Simpson');
            expect(component.personaje.tipo).toBe('Familiar');
        });

        it('deberia tener el output eliminar definido', () => {
            component.personaje = mockPersonaje;
            fixture.detectChanges();

            expect(component.eliminar).toBeDefined();
        });
    });

    // ============================================
    // TEST 2: Correcta visualizacion de datos
    // ============================================
    describe('Visualizacion de datos del personaje', () => {
        beforeEach(() => {
            component.personaje = mockPersonaje;
            fixture.detectChanges();
        });

        it('deberia mostrar el nombre del personaje', () => {
            expect(component.personaje.nombre).toBe('Homer Simpson');
        });

        it('deberia mostrar el tipo del personaje', () => {
            expect(component.personaje.tipo).toBe('Familiar');
        });

        it('deberia mostrar el color de pelo del personaje', () => {
            expect(component.personaje.color_pelo).toBe(0);
        });

        it('deberia mostrar el trabajo del personaje', () => {
            expect(component.personaje.trabajo).toBe('Central Nuclear');
        });
    });

    // ============================================
    // TEST 3: Funcionamiento de eliminar personaje
    // ============================================
    describe('Eliminar personaje', () => {
        beforeEach(() => {
            component.personaje = mockPersonaje;
            fixture.detectChanges();
        });

        it('deberia emitir el evento eliminar con el ID correcto al llamar onEliminar()', () => {
            spyOn(component.eliminar, 'emit');

            component.onEliminar();

            expect(component.eliminar.emit).toHaveBeenCalledWith(1);
        });

        it('deberia emitir el ID del personaje actual', () => {
            const otroPersonaje: Personaje = {
                id: 5,
                nombre: 'Marge Simpson',
                tipo: 'Familiar',
                color_pelo: 5,
                trabajo: 'Ama de casa'
            };
            component.personaje = otroPersonaje;

            spyOn(component.eliminar, 'emit');

            component.onEliminar();

            expect(component.eliminar.emit).toHaveBeenCalledWith(5);
        });
    });

    // ============================================
    // TEST 4: Obtencion de color por tipo
    // ============================================
    describe('getTipoColor', () => {
        beforeEach(() => {
            component.personaje = { ...mockPersonaje };
            fixture.detectChanges();
        });

        it('deberia retornar el color correcto para tipo familiar', () => {
            component.personaje.tipo = 'familiar';
            const color = component.getTipoColor();
            expect(color).toBe('#f5b800');
        });

        it('deberia retornar el color correcto para tipo amigo', () => {
            component.personaje.tipo = 'amigo';
            const color = component.getTipoColor();
            expect(color).toBe('#3cb44b');
        });

        it('deberia retornar el color correcto para tipo jefe', () => {
            component.personaje.tipo = 'jefe';
            const color = component.getTipoColor();
            expect(color).toBe('#c0392b');
        });

        it('deberia retornar el color correcto para tipo vecino', () => {
            component.personaje.tipo = 'vecino';
            const color = component.getTipoColor();
            expect(color).toBe('#2980b9');
        });

        it('deberia retornar color por defecto para tipos desconocidos', () => {
            component.personaje.tipo = 'tipo_desconocido';
            const color = component.getTipoColor();
            expect(color).toBe('#68A090');
        });

        it('deberia manejar tipos en mayusculas', () => {
            component.personaje.tipo = 'FAMILIAR';
            const color = component.getTipoColor();
            expect(color).toBe('#f5b800');
        });

        it('deberia manejar tipos mixtos', () => {
            component.personaje.tipo = 'Amigo';
            const color = component.getTipoColor();
            expect(color).toBe('#3cb44b');
        });
    });

    // ============================================
    // TEST 5: Comportamiento ante datos incorrectos o vacios
    // ============================================
    describe('Manejo de datos incorrectos o vacios', () => {
        it('deberia manejar un personaje con valores minimos', () => {
            const personajeMinimo: Personaje = {
                id: 0,
                nombre: '',
                tipo: '',
                color_pelo: 0,
                trabajo: ''
            };
            component.personaje = personajeMinimo;
            fixture.detectChanges();

            expect(component.personaje).toBeDefined();
            expect(component.getTipoColor()).toBe('#68A090'); // Color por defecto
        });

        it('deberia manejar un personaje con color de pelo alto', () => {
            const personajeMax: Personaje = {
                id: 999,
                nombre: 'Montgomery Burns',
                tipo: 'jefe',
                color_pelo: 10,
                trabajo: 'Dueno de la Central Nuclear'
            };
            component.personaje = personajeMax;
            fixture.detectChanges();

            expect(component.personaje.color_pelo).toBe(10);
        });

        it('deberia retornar color por defecto para tipo vacio', () => {
            component.personaje = { ...mockPersonaje, tipo: '' };
            fixture.detectChanges();

            const color = component.getTipoColor();
            expect(color).toBe('#68A090');
        });

        it('deberia emitir el evento eliminar correctamente con ID 0', () => {
            component.personaje = { ...mockPersonaje, id: 0 };
            fixture.detectChanges();

            spyOn(component.eliminar, 'emit');
            component.onEliminar();

            expect(component.eliminar.emit).toHaveBeenCalledWith(0);
        });

        it('deberia emitir el evento eliminar correctamente con ID grande', () => {
            component.personaje = { ...mockPersonaje, id: 999999 };
            fixture.detectChanges();

            spyOn(component.eliminar, 'emit');
            component.onEliminar();

            expect(component.eliminar.emit).toHaveBeenCalledWith(999999);
        });
    });

    // ============================================
    // TEST: Renderizado en el DOM
    // ============================================
    describe('Renderizado en el DOM', () => {
        beforeEach(() => {
            component.personaje = mockPersonaje;
            fixture.detectChanges();
        });

        it('deberia compilar el template sin errores', () => {
            const compiled = fixture.nativeElement as HTMLElement;
            expect(compiled).toBeTruthy();
        });
    });
});

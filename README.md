# SimpsonsDex

Aplicación full-stack para gestionar una colección de personajes de **Los Simpsons**.
Construida reutilizando la arquitectura del proyecto de referencia **MarioDex**
(Laravel REST API + Angular SPA) y sustituyendo completamente el dominio de negocio
según los requisitos de los PDFs (UT2 Angular, UT3 Laravel, UT4 Testing, UT5 Despliegue).

> El mapeo completo MarioDex → SimpsonsDex está documentado en [`MAPPING.md`](./MAPPING.md).
> El informe final de cambios está al final de este documento.

## Estructura del proyecto

```
.
├── laravel_backend/     # API REST Laravel (PHP 8.2)
│   ├── app/Http/Controllers/PersonajeController.php
│   ├── app/Models/Personaje.php
│   ├── database/migrations/..._create_personajes_table.php
│   ├── database/factories/PersonajeFactory.php
│   ├── database/seeders/PersonajeSeeder.php
│   ├── routes/api.php            # CRUD REST /api/personajes
│   ├── routes/web.php            # formulario web (UT3)
│   ├── resources/views/personajes/create.blade.php
│   ├── tests/                    # PHPUnit (Unit + Feature)
│   └── Dockerfile                # despliegue Render (UT5)
└── frontend/            # SPA Angular 21
    └── src/app/
        ├── core/services/personaje.service.ts   # estado reactivo (BehaviorSubject) + CRUD HTTP
        ├── core/models/personaje.model.ts
        └── features/simpson/
            ├── simpsons-dex-page/   # página principal (lista + modal)
            ├── personaje-item/      # tarjeta de personaje
            └── nuevo-personaje/     # formulario reactivo de alta
```

## Entidad: `Personaje`

| Campo        | Tipo    | Validación                              |
|--------------|---------|-----------------------------------------|
| `id`         | integer | PK autoincremental                      |
| `nombre`     | string  | obligatorio, mínimo 3 caracteres        |
| `tipo`       | string  | obligatorio (Familiar, Amigo, Jefe, Vecino) |
| `color_pelo` | integer | obligatorio                             |
| `trabajo`    | string  | obligatorio                             |
| `created_at` / `updated_at` | timestamp | gestionados por Eloquent     |

## Diagrama lógico de la base de datos

Modelo de una sola entidad (réplica estructural de MarioDex, sin relaciones externas):

```
┌─────────────────────────────┐
│          personaje          │
├─────────────────────────────┤
│ PK  id           BIGINT     │
│     nombre       VARCHAR    │  NOT NULL, min 3
│     tipo         VARCHAR    │  NOT NULL
│     color_pelo   INTEGER    │  NOT NULL
│     trabajo      VARCHAR    │  NOT NULL
│     created_at   TIMESTAMP  │
│     updated_at   TIMESTAMP  │
└─────────────────────────────┘
```

- **Clave primaria:** `id` (autoincremental).
- **Claves foráneas:** ninguna (modelo de entidad única, igual que MarioDex).
- **Restricciones:** todos los campos de negocio son `NOT NULL`; `nombre` valida longitud mínima 3 en la capa de aplicación (FormRequest/validate).

## API REST

| Método | Endpoint                | Acción                       |
|--------|-------------------------|------------------------------|
| GET    | `/api/personajes`       | Listar todos los personajes  |
| GET    | `/api/personajes/{id}`  | Obtener un personaje         |
| POST   | `/api/personajes`       | Crear un personaje           |
| PUT    | `/api/personajes/{id}`  | Actualizar un personaje      |
| DELETE | `/api/personajes/{id}`  | Eliminar un personaje        |

Respuesta JSON estándar: `{ success, data, message }`.

## Puesta en marcha

### Backend (Laravel)

```bash
cd laravel_backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve            # http://localhost:8000
```

### Frontend (Angular)

```bash
cd frontend
npm install
ng serve                     # http://localhost:4200
```

El frontend consume `environment.apiUrl` (`http://localhost:8000/api` en desarrollo).

## Testing (UT4)

```bash
# Backend
cd laravel_backend && php artisan test

# Frontend
cd frontend && ng test
```

Cobertura equivalente a MarioDex:
- **Laravel Unit:** `PersonajeModelTest` (modelo, fillable, factory, casts), `PersonajeControllerTest` (CRUD + validaciones).
- **Laravel Feature:** `PersonajeApiTest` (endpoints REST, códigos 200/201/404/422).
- **Angular:** `personaje.service.spec.ts` (CRUD + mocks `HttpTestingController`), `simpsons-dex-page.component.spec.ts` (render lista, eliminar), `personaje-item.component.spec.ts` (inputs/outputs, colores), `nuevo-personaje.component.spec.ts` (formulario reactivo y validaciones), `app.spec.ts`.

## Despliegue (UT5)

El backend incluye un `Dockerfile` (PHP 8.2 + Apache) preparado para **Render**, que ejecuta
migraciones y seeders en el arranque. Ver `render.yaml` para la definición de servicios.
La URL de la API en producción se configura en `frontend/src/environments/environment.prod.ts`.

---

## Informe final de cambios (MarioDex → SimpsonsDex)

| Archivo original (MarioDex) | Archivo modificado (SimpsonsDex) | Motivo del cambio | Requisito PDF |
|---|---|---|---|
| `app/Models/Personaje.php` | mismo | `fillable`: `nombre, tipo, color_pelo, trabajo`; casts `color_pelo:integer` | UT3 entidad/campos |
| `database/migrations/..._create_personajes_table.php` | mismo | columnas `color_pelo` (int) y `trabajo` (string) en lugar de `nivel`/`mundo` | UT3 migración |
| `app/Http/Controllers/PersonajeController.php` | mismo | validaciones `color_pelo`/`trabajo`; añadidos `create()`+`storeWeb()` (formulario web) | UT3 CRUD + validación + formulario |
| `database/factories/PersonajeFactory.php` | mismo | datos Simpsons; estados `tipoFamiliar/tipoAmigo/tipoJefe` | UT4 factories |
| `database/seeders/PersonajeSeeder.php` | mismo | personajes reales de Los Simpsons | UT3 seeders |
| `routes/api.php` | mismo | comentarios y dominio SimpsonsDex | UT3 API REST |
| `routes/web.php` | mismo | rutas del formulario web `personajes.create/store` | UT3 rutas web |
| (nuevo) `resources/views/personajes/create.blade.php` | nuevo | formulario Blade con validación y errores | UT3 formulario |
| `tests/Unit/PersonajeModelTest.php` | reescrito | valida modelo/fillable/factory con campos nuevos | UT4 tests unitarios |
| `tests/Unit/PersonajeControllerTest.php` | reescrito | valida CRUD y reglas de validación nuevas | UT4 tests unitarios |
| `tests/Feature/PersonajeApiTest.php` | reescrito | valida endpoints REST y códigos de estado | UT4 tests integración |
| `core/services/personaje.service.ts` | mismo | estado reactivo `BehaviorSubject` + CRUD; tipos `color_pelo/trabajo` | UT2 servicio/estado |
| `core/models/personaje.model.ts` | mismo | interfaz `Personaje` con `color_pelo`/`trabajo` + DTOs | UT2 modelos/interfaces |
| `features/mario/mario-page/*` | `features/simpson/simpsons-dex-page/*` (`SimpsonsDexPageComponent`) | página principal renombrada al nuevo dominio | UT2 vistas/listado |
| `features/mario/mario-item/*` | `features/simpson/personaje-item/*` (`PersonajeItemComponent`) | tarjeta de personaje; colores por tipo Simpsons | UT2 componentes |
| `features/mario/nuevo-personaje/*` | `features/simpson/nuevo-personaje/*` (`NuevoPersonajeComponent`) | formulario reactivo con validaciones nuevas | UT2 formularios CRUD |
| `app.routes.ts` | mismo | ruta raíz a `SimpsonsDexPageComponent` | UT2 routing |
| `app.component.ts` (duplicado) | eliminado; raíz unificada en `app.ts` | evitar dos componentes raíz | — (coherencia) |
| `app.ts` / `app.html` / `app.spec.ts` | reescritos | shell `App` con título SimpsonsDex + router-outlet | UT2 estructura |
| `core/services/personaje.service.spec.ts` | reescrito | mocks HTTP con datos Simpsons | UT4 tests servicios |
| `index.html`, `package.json`, `angular.json`, `karma.conf.js`, `environment.prod.ts`, `global_styles.css` | mismos | renombrado `mariodex/mini-pokedex` → `simpsonsdex` | UT5/renombrado |
| `Dockerfile` | mismo | despliegue Laravel en Render (migraciones + seed) | UT5 despliegue |
| (nuevo) `render.yaml` | nuevo | definición de servicios para Render | UT5 despliegue |

# Documento de mapeo: MarioDex → SimpsonsDex

Este documento define la correspondencia completa entre el proyecto de referencia
**MarioDex** y el nuevo proyecto **SimpsonsDex**, antes de modificar el código.
El nuevo dominio se extrae exclusivamente de los PDFs (UT2 Angular, UT3 Laravel,
UT4 Testing, UT5 Despliegue).

## 1. Dominio de negocio

| Concepto | MarioDex | SimpsonsDex |
|---|---|---|
| Aplicación | MarioDex (universo Mario) | SimpsonsDex (universo Los Simpsons) |
| Entidad | Personaje | Personaje |
| Temática | Personajes de Mario | Personajes de Los Simpsons |

## 2. Campos de la entidad `Personaje`

Según UT3 (Laravel) y UT2 (Angular):

| MarioDex | Tipo | SimpsonsDex | Tipo | Validación (UT3) |
|---|---|---|---|---|
| `nombre` | string | `nombre` | string | obligatorio, min 3 |
| `tipo` | string | `tipo` | string | obligatorio (Familiar, Amigo, Jefe, Vecino) |
| `mundo` | string | `trabajo` | string | obligatorio |
| `nivel` | integer (1-100) | `color_pelo` | integer | obligatorio |

> El PDF UT3 indica "color de pelo (integer)". Se modela como `color_pelo` (entero,
> p.ej. código/identificador de color). `trabajo` sustituye a `mundo`.

## 3. Base de datos

| MarioDex | SimpsonsDex |
|---|---|
| tabla `personaje` | tabla `personaje` |
| columnas: nombre, tipo, mundo, nivel | columnas: nombre, tipo, color_pelo, trabajo |
| migración `create_personajes_table` | migración `create_personajes_table` (campos nuevos) |

## 4. Backend Laravel (estructura idéntica)

| Archivo original | Archivo nuevo | Motivo |
|---|---|---|
| `app/Models/Personaje.php` | igual | fillable: nombre, tipo, color_pelo, trabajo |
| `app/Http/Controllers/PersonajeController.php` | igual | validaciones color_pelo/trabajo, +create() (UT3) |
| `database/migrations/..._create_personajes_table.php` | igual | columnas color_pelo, trabajo |
| `database/factories/PersonajeFactory.php` | igual | datos Simpsons; estados tipoFamiliar/tipoJefe |
| `database/seeders/PersonajeSeeder.php` | igual | personajes Simpsons reales |
| `routes/api.php` | igual | comentarios SimpsonsDex |
| `routes/web.php` | igual | mensaje SimpsonsDex API |
| `config/cors.php` | igual | orígenes frontend |

## 5. Frontend Angular

| Original | Nuevo | Motivo |
|---|---|---|
| `core/services/personaje.service.ts` (`PersonajeService`) | igual | servicio con `BehaviorSubject` (estado reactivo, UT2) + CRUD HTTP; campos color_pelo/trabajo |
| `core/models/personaje.model.ts` | igual | campos color_pelo/trabajo |
| `core/models/api-response.model.ts` | igual | sin cambios estructurales |
| `features/mario/mario-page/` | `features/simpson/simpsons-dex-page/` (`SimpsonsDexPageComponent`) | página principal de la colección |
| `features/mario/mario-item/` | `features/simpson/personaje-item/` (`PersonajeItemComponent`) | tarjeta de personaje |
| `features/mario/nuevo-personaje/` | `features/simpson/nuevo-personaje/` (`NuevoPersonajeComponent`) | formulario CRUD reactivo |
| `app.routes.ts` | igual | ruta a `SimpsonsDexPageComponent` |
| `app.component.ts` (duplicado) | eliminado; raíz unificada en `app.ts` (`App`) | evitar componente raíz duplicado |

## 6. Tests

| Original | Nuevo | Valida |
|---|---|---|
| `tests/Unit/PersonajeControllerTest.php` | igual | CRUD + validación (UT4) |
| `tests/Unit/PersonajeModelTest.php` | igual | modelo, fillable, factory (UT4) |
| `tests/Feature/PersonajeApiTest.php` | igual | endpoints REST 200/404/422 (UT4) |
| `simpson.service.spec.ts` | reescrito | servicio CRUD + mocks HTTP (UT4) |
| `simpsons-dex-page.component.spec.ts` | reescrito | componente, lista, eliminar (UT4) |
| `nuevo-personaje.component.spec.ts` | nuevo | formulario y validaciones (UT4) |

## 7. Despliegue (UT5)

| Original | Nuevo | Motivo |
|---|---|---|
| `Dockerfile` | igual | despliegue Laravel en Render |
| `environment.prod.ts` | `simpsonsdex-api.onrender.com` | URL API producción |
| `render.yaml` | nuevo | configuración servicios Render |

## 8. Renombrado completo (sin referencias residuales)

`Mario` → `Simpson` / `Personaje Simpson`, `MarioDex` → `SimpsonsDex`,
`mariodex` → `simpsonsdex`, `mundo` → `trabajo`, `nivel` → `color_pelo`,
carpeta `features/mario` → `features/simpson`.

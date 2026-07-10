# Gestión de Tareas

Una app simple de gestión de tareas que armé para un challenge técnico. Nada del otro mundo: creás tareas, les ponés prioridad y etiquetas, las filtrás por estado/fecha y las vas moviendo entre pendiente, en progreso y completada.

## Stack

- **Backend:** Laravel 12 (PHP 8.2)
- **Frontend:** Vue 3 + Vite + Pinia
- **Base de datos:** MySQL 8
- **Estilos:** Tailwind CSS 3
- **Contenedores:** Docker + Docker Compose

## Cómo correrlo

Necesitás Docker y Docker Compose instalados.

```bash
# 1. Clonar el repo
git clone <url-del-repo>
cd gestion-de-tareas

# 2. Copiar variables de entorno
cp .env.example .env

# 3. Levantar todo (se configura solo)
docker compose up -d
```

Todo se configura automáticamente: dependencias, .env, key, migraciones y datos de prueba.

Después abrí el frontend en [http://localhost:5173](http://localhost:5173).

### Usuario de prueba

| Email | Contraseña |
|-------|-----------|
| `admin@test.com` | `password` |

El backend expone la API en [http://localhost](http://localhost) (puerto 80).

### Tests (opcional, ya se ejecutan automáticamente al levantar)

Si querés correrlos manualmente:

```bash
# Backend — todos los tests
docker exec gestion-tareas-app php artisan test

# Backend — solo feature tests (API)
docker exec gestion-tareas-app php artisan test --testsuite=Feature

# Backend — solo unit tests (Service + Repository)
docker exec gestion-tareas-app php artisan test --testsuite=Unit

# Backend — un test específico por nombre
docker exec gestion-tareas-app php artisan test --filter="test_can_create_task"

# Frontend
docker exec -w /app gestion-tareas-frontend npm run test -- --run
```

## Endpoints de la API

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/tareas` | Listar tareas (acepta filtros por `estado`, `fecha_desde`, `fecha_hasta`) |
| POST | `/api/tareas` | Crear tarea |
| GET | `/api/tareas/{id}` | Ver una tarea |
| PATCH | `/api/tareas/{id}` | Actualizar tarea |
| DELETE | `/api/tareas/{id}` | Eliminar tarea (soft delete) |
| PATCH | `/api/tareas/{id}/estado` | Cambiar estado de la tarea |
| GET | `/api/prioridades` | Listar prioridades |
| GET | `/api/etiquetas` | Listar etiquetas |

## Arquitectura

El backend está dividido en capas:

```
Controller → Service → Repository → Model
```

El controller solo recibe requests y devuelve responses. El service tiene la lógica de negocio. El repository centraliza los queries. Los models de Eloquent manejan las relaciones y la persistencia.

En el frontend:

```
Views → Components → Composables → Pinia Store → API Layer
```

La store de Pinia maneja el estado global, los composables encapsulan la lógica reusable, y la API layer centraliza las llamadas HTTP con Axios.

## Nota sobre el frontend

El frontend corre con Vite en modo desarrollo dentro de Docker, con hot reload habilitado. Eso significa que cualquier cambio que hagas en un archivo `.vue` se refleja en el navegador sin recargar la página. En producción lo compilarías a estático y lo servirías desde Nginx.

## Autor

Hecho por Jorge para un challenge técnico. Si algo no funciona, probablemente sea culpa del café de medianoche o el mate jaja.

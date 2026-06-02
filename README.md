# V-Store — Control de Gastos Vehiculares

App web para gestionar gastos y repuestos de vehículos.

## Stack

- **Backend:** Laravel 11 + PHP 8.3
- **Frontend:** Vue 3 + Vite + Tailwind CSS
- **Base de datos:** MySQL 8.0
- **Auth:** Laravel Sanctum (cookie-based SPA)
- **Infra:** Docker Compose (backend + frontend + mysql)

## Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/)
- Node.js 20+ (solo para dev del frontend con hot reload)

## Levantar el proyecto completo (Docker)

Los tres servicios (mysql, backend, frontend) se despliegan con un solo comando:

```bash
docker compose up -d
```

Esto levanta:
- **MySQL** en `localhost:3307`
- **Backend (Laravel + Nginx)** en `http://localhost:8000`
- **Frontend (Vue build + Nginx)** en `http://localhost:5173`

### Inicializar base de datos

```bash
docker compose exec backend php artisan migrate
```

### Servicios individuales

```bash
# Solo MySQL
docker compose up -d mysql

# Solo backend (requiere mysql corriendo)
docker compose up -d --build backend

# Solo frontend (requiere backend corriendo)
docker compose up -d --build frontend
```

### Logs

```bash
docker compose logs -f        # Todos los servicios
docker compose logs -f backend
docker compose logs -f mysql
docker compose logs -f frontend
```

## Desarrollo frontend (hot reload)

El frontend dentro de Docker sirve el build estático (sin recarga automática). Para desarrollo con recarga automática al editar archivos:

```bash
cd frontend
npm install
npm run dev
```

Esto inicia Vite en `http://localhost:5173` con proxy a la API en `http://localhost:8000`.

> Si la API corre en otro puerto, ajusta el proxy en `frontend/vite.config.js`.

## Comandos útiles

```bash
# Detener contenedores
docker compose down

# Reconstruir un servicio tras cambios de código
docker compose build backend
docker compose build frontend
docker compose up -d

# Acceder al contenedor backend
docker compose exec backend bash

# Ver estado de migraciones
docker compose exec backend php artisan migrate:status
```

## Funcionalidades

- Registro e inicio de sesión
- CRUD de vehículos
- Registro de gastos (gasolina, llantas, frenos, aceite, mantenimiento, seguro, impuestos)
- Inventario de repuestos (nombre, precio, fecha de compra, cantidad, notas)
- Modo oscuro
- Confirmación antes de eliminar

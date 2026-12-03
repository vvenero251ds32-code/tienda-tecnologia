# Sistema Web para la Gestión de Pedidos de una Tienda en Línea de Tecnología y Accesorios

Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).

## Requisitos
- PHP 8.3 o superior con extensiones `pdo_pgsql` y `pgsql`
- Composer 2 y PostgreSQL

## Instalación
1. `git clone https://github.com/vvenero251ds32-code/tienda-tecnologia.git`
2. `cd tienda-tecnologia`
3. `composer install`
4. `copy .env.example .env` (y completar `DB_PASSWORD`)
5. `php artisan key:generate`
6. Crear la base de datos `tienda_tecnologia` en PostgreSQL
7. `php artisan migrate`
8. `php artisan serve`

## Cuentas de prueba (Guía 05)

Contraseña para todas las cuentas sembradas: `password`

| Rol | Correo | Nombre | Acceso |
| :--- | :--- | :--- | :--- |
| Administrador (`admin`) | `admin@tienda.pe` | Administrador Tienda | Gestión total de productos, categorías y usuarios |
| Cliente (`cliente`) | `cliente@tienda.pe` | Carlos Mendoza Quispe | Consulta de catálogo y fichas de productos |

## Matriz de permisos por rol

| Acción / Módulo | Administrador | Cliente | Visitante (sin sesión) |
| :--- | :---: | :---: | :---: |
| Iniciar y cerrar sesión (`/login`, `/logout`) | ✔ | ✔ | Solo `/login` |
| Ver catálogo y ficha de productos | ✔ | ✔ | ✖ (redirige a `/login`) |
| Crear, editar y eliminar productos | ✔ | ✖ (`403`) | ✖ |
| Gestionar categorías y baja lógica | ✔ | ✖ (`403`) | ✖ |
| Gestionar usuarios y asignar roles | ✔ | ✖ (`403`) | ✖ |

Autor: Vanessa Emma Venero La Rosa
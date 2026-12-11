# Sistema Web para la Gestión de Pedidos de una Tienda en Línea de Tecnología y Accesorios

Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).

## Requisitos
- PHP 8.3 o superior con extensiones `pdo_pgsql` y `pgsql`
- Composer 2 y PostgreSQL

## Instalación
1. `git clone https://github.com/vvenero251ds32-code/tienda-tecnologia.git`
2. `cd tienda-tecnologia`
3. `composer install`
4. `copy .env.example .env` (completar `DB_PASSWORD` y verificar `APP_TIMEZONE=America/Lima`)
5. `php artisan key:generate`
6. Crear la base de datos `tienda_tecnologia` en PostgreSQL
7. `php artisan migrate --seed`
8. `php artisan serve`

## Cuentas de prueba (Guía 05)

Contraseña para todas las cuentas sembradas: `password`

| Rol | Correo | Nombre | Acceso |
| :--- | :--- | :--- | :--- |
| Administrador (`admin`) | `admin@tienda.pe` | Administrador Tienda | Gestión total de productos, categorías, marcas, usuarios, validación de pagos y despacho de pedidos |
| Cliente (`cliente`) | `cliente@tienda.pe` | Carlos Mendoza Quispe | Consulta de catálogo, carrito, direcciones, registro de pedidos, pagos y seguimiento de sus compras |

## Matriz de permisos por rol

| Acción / Módulo | Administrador | Cliente | Visitante (sin sesión) |
| :--- | :---: | :---: | :---: |
| Iniciar y cerrar sesión (`/login`, `/logout`) | ✅ | ✅ | Solo `/login` |
| Ver catálogo y ficha de productos | ✅ | ✅ | ❌ (redirige a `/login`) |
| Crear, editar y eliminar productos | ✅ | ❌ (`403`) | ❌ |
| Gestionar categorías, marcas y baja lógica | ✅ | ❌ (`403`) | ❌ |
| Gestionar usuarios y asignar roles | ✅ | ❌ (`403`) | ❌ |
| Gestionar carrito y direcciones de envío | ❌ (`403`) | ✅ | ❌ |
| Generar pedidos (`StorePedidoRequest`) | ❌ (`403`) | ✅ | ❌ |
| Listar pedidos y agenda operativa diaria (`/pedidos`) | Todos los pedidos | Solo los propios | ❌ |
| Ver detalle de un pedido (`PedidoPolicy::view`) | Cualquier pedido | Solo sus pedidos (`403` si es ajeno) | ❌ |
| Registrar pagos en pedidos pendientes | ❌ | Solo en sus pedidos | ❌ |
| Validar pagos y cambiar estado de pedidos (`PedidoPolicy::cambiarEstado`) | ✅ | ❌ (`403`) | ❌ |

## Evidencias y pruebas por guía
- `docs/pruebas/guia03-productos.md` — Catálogo, listado y CRUD de productos
- `docs/pruebas/guia04-categorias-marcas.md` — Gestión de categorías, marcas y baja lógica
- `docs/pruebas/guia05-autenticacion-roles.md` — Autenticación, roles y middleware de acceso
- `docs/pruebas/guia06-pedidos-reglas-negocio.md` — Máquina de estados, `StorePedidoRequest`, agenda diaria y `PedidoPolicy`

Autor: Vanessa Emma Venero La Rosa
# Pruebas de autenticación y roles (Guía 05)

Fecha: 03/12/2026 · Proyecto: Tienda en Línea de Tecnología y Accesorios

| Caso | Acción | Resultado esperado | RF / RN | Obtenido |
| :--- | :--- | :--- | :--- | :--- |
| CP01 | Ingresar como `admin@tienda.pe` con contraseña `password` | Inicio con «Administrador» y botón Salir | RF01 | OK |
| CP02 | Ingresar con contraseña equivocada | «Correo o contraseña incorrectos.» y conserva el correo | RF01 | OK |
| CP03 | Ingresar con correo inexistente | El mismo mensaje del CP02 sin revelar existencia | RF01 | OK |
| CP04 | Enviar el formulario `/login` vacío | Dos mensajes de campo obligatorio en español | RF01 | OK |
| CP05 | Seis intentos fallidos seguidos en `/login` | Respuesta `429 Too Many Requests` (`throttle:5,1`) | RF01 | OK |
| CP06 | Sin sesión, abrir `/productos` | Redirige a `/login` y, al ingresar, vuelve a `/productos` (`intended`) | RF03 | OK |
| CP07 | Con sesión activa, abrir `/login` | Redirige al inicio (`guest`) | RF01 | OK |
| CP08 | Pulsar Salir y luego abrir `/productos` | Cierra sesión en BD y vuelve a pedir `/login` | RF01 | OK |
| CP09 | Cliente: navegar `/productos` y ver ficha | Lectura sin botones `+ Registrar producto`, `Editar` ni `Eliminar` | RF03 | OK |
| CP10 | Cliente: abrir `/categorias`, `/usuarios` o `/productos/create` | Página personalizada `403 · Acceso denegado` con rol Cliente | RF03 | OK |
| CP11 | Admin: registrar, editar y eliminar productos y categorías | Acceso completo a todas las rutas y botones del catálogo | RF03 | OK |
| CP12 | Admin: crear usuario con clave de menos de 8 caracteres | Mensaje «La contraseña debe tener al menos 8 caracteres.» | RF02 | OK |
| CP13 | Admin: crear usuario con correo duplicado | Mensaje «Ya existe un usuario con ese correo.» | RF02 | OK |
| CP14 | Admin: crear usuario (`sofia@tienda.pe`) y entrar con él | Ingresa con rol Cliente y menú restringido | RF02 | OK |
| CP15 | Admin: editar usuario sin escribir nueva contraseña | Actualiza datos conservando la clave anterior | RF02 | OK |
| CP16 | Admin: intentar cambiar su propio rol o eliminarse | Bloqueo de autobloqueo (`No puedes cambiar tu propio rol.` / sin botón Eliminar) | RF02 | OK |
| CP17 | Ejecutar `php artisan route:list -v --path=productos` | Muestra `rol:admin` en escritura/eliminación y `auth` en lectura | RF03 | OK |
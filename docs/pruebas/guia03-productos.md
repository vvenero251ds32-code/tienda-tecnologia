# Pruebas unitarias del módulo Productos (Guía 03)

Fecha: 30/11/2026 · Proyecto: Tienda en Línea de Tecnología y Accesorios

| Caso | Acción | Resultado esperado | Obtenido |
| :--- | :--- | :--- | :--- |
| CP01 | Abrir `/productos` | Listado paginado (10 por pág.) y enlace «Siguiente »» | OK |
| CP02 | Buscar por SKU (`LOG-G502`) | Filtra el producto correspondiente | OK |
| CP03 | Buscar por nombre en minúsculas (`mouse`) | Coincidencias sin distinguir mayúsculas (`ilike`) | OK |
| CP04 | Filtrar por categoría y cambiar de página | Conserva `?categoria_id=` en la URL (`withQueryString`) | OK |
| CP05 | Enviar formulario `/productos/create` vacío | Errores en español bajo cada campo obligatorio | OK |
| CP06 | Ingresar SKU duplicado (`LOG-G502`) | Mensaje «Ya existe un producto registrado con este SKU.» | OK |
| CP07 | Ingresar `precio_oferta` mayor que `precio_regular` | Mensaje «El precio de oferta debe ser menor al precio regular.» | OK |
| CP08 | Ingresar `fin_oferta` anterior a `inicio_oferta` | Mensaje «La fecha de fin de oferta no puede ser anterior al inicio.» | OK |
| CP09 | Ingresar `stock` negativo (`-1`) | Mensaje «El campo stock debe ser como mínimo 0.» y datos conservados | OK |
| CP10 | Registrar un producto válido | Redirección a la ficha con aviso verde | OK |
| CP11 | Editar producto sin modificar su SKU | Actualiza sin falso error de SKU duplicado; aviso verde | OK |
| CP12 | Editar producto colocando el SKU de otro | Rechaza con mensaje de SKU duplicado | OK |
| CP13 | Eliminar producto con pedidos/carritos asociados | Aviso rojo impidiendo borrado; producto se conserva | OK |
| CP14 | Eliminar producto sin historial comercial | Eliminación exitosa; redirección al catálogo con aviso verde | OK |
| CP15 | Abrir `/productos/99999` | Página 404 Not Found | OK |
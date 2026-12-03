# Pruebas unitarias del módulo Categorías (Guía 04)

Fecha: 02/12/2026 · Proyecto: Tienda en Línea de Tecnología y Accesorios

| Caso | Acción | Resultado esperado | Obtenido |
| :--- | :--- | :--- | :--- |
| CP01 | Ejecutar `php artisan route:list --path=categorias` | 7 rutas registradas sin `destroy` y con `PATCH categorias/{categoria}/estado` | OK |
| CP02 | Abrir `/categorias` | Listado de categorías activas con conteo de productos y `<x-estado>` verde | OK |
| CP03 | Filtrar por estado `Inactivas` / `Todas` | Filtra correctamente usando scopes `scopeActivas` y `scopeInactivas` | OK |
| CP04 | Combinar filtro de estado + búsqueda por nombre (`ilike`) | Devuelve solo coincidencias que cumplen ambas condiciones | OK |
| CP05 | Enviar `/categorias/create` vacío | Mensaje en español «El campo nombre de la categoría es obligatorio.» | OK |
| CP06 | Ingresar nombre con menos de 3 caracteres (`PC`) | Mensaje «El campo nombre de la categoría debe tener al menos 3 caracteres.» | OK |
| CP07 | Ingresar nombre duplicado (`Monitores`) | Mensaje «Ya existe una categoría registrada con este nombre.» | OK |
| CP08 | Registrar categoría válida (`Impresoras y Escáneres`) | Redirección al listado con aviso verde de confirmación | OK |
| CP09 | Abrir ficha `/categorias/1` (Periféricos) | Muestra estado, total y lista de productos asociados con marca y precio | OK |
| CP10 | Editar categoría sin cambiar su nombre | Actualiza sin falso error de duplicado (`Rule::unique()->ignore()`) | OK |
| CP11 | Editar categoría colocando el nombre de otra (`Monitores`) | Rechaza con mensaje de nombre duplicado | OK |
| CP12 | Desactivar categoría con productos activos (`Periféricos`) | Aviso verde indicando cantidad de productos activos; cambia a `Inactivo` | OK |
| CP13 | Activar categoría inactiva | Aviso verde «Categoría activada.» y cambio de insignia a `Activo` | OK |
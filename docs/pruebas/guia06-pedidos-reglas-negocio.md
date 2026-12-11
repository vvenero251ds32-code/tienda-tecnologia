# Guía 06 · Lógica de negocio en el servidor, validación avanzada y Policies (Pedidos)

## 1. Configuración y máquina de estados (`App\Models\Pedido`)
- Zona horaria configurada en `.env` como `APP_TIMEZONE=America/Lima`.
- Definición de estados (`pendiente`, `pagado`, `enviado`, `entregado`, `cancelado`), tabla de transiciones permitidas (`TRANSICIONES`), métodos de negocio (`esEditable()`, `transicionesPermitidas()`) y scopes (`activos()`, `visiblesPara(User $user)`).

## 2. Listado con filtros combinados y agenda operativa diaria
- Validación en servidor de los filtros `fecha` (`Y-m-d`), `estado` (`Rule::in(Pedido::ESTADOS)`) y `buscar` (nombre o documento del cliente para administrador).
- Tarjetas resumen del día (`Pedidos`, `Pendientes de pago`, `Listos para despachar`, `Enviados / Entregados` y `Facturación / Total comprado del día`) con alcance automático por rol (`visiblesPara`).
- Navegación diaria rápida (`← Día anterior`, `Pedidos de hoy`, `Día siguiente →`, `Ver todos`).

## 3. Validación centralizada y reglas de negocio en servidor (`StorePedidoRequest`)
- Verificación de propiedad y vigencia de la dirección de envío (`Rule::exists('direcciones', 'id')->where('user_id', ...)->whereNull('deleted_at')`), bloqueando manipulaciones desde el navegador (F12).
- Verificación en `withValidator` de carrito activo, productos activos y stock disponible antes de ejecutar la transacción con `lockForUpdate()`.

## 4. Autorización por registro (`PedidoPolicy`) y control de transiciones
- `PedidoPolicy::view`: permite ver el detalle solo al administrador o al propietario del pedido; devuelve `403` con mensaje en español (`Este pedido no pertenece a tu cuenta.`) ante accesos no autorizados.
- `PedidoPolicy::cambiarEstado`: restringe cambios de estado al administrador y valida que el destino pertenezca a `transicionesPermitidas()`, ocultando el formulario cuando el pedido está finalizado (`entregado` o `cancelado`).
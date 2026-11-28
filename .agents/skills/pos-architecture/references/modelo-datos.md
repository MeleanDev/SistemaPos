# Modelo de Datos, Enums, Tasas e Impresión por Tenant

> Fuente de verdad verificada sobre `app/Models/` (40 modelos), `database/migrations/` (61 migraciones) y `datavault` (54 tablas). No existe `app/Enums/`.

## 1. Convenciones globales del esquema
- **Sin `SoftDeletes`:** ninguna tabla tiene `deleted_at`. El borrado lógico usa `estado` (`boolean`) o estados terminales (`'anulada'`).
- **Sin Global Scopes de tenencia:** el aislamiento multi-empresa es manual en Services/Controllers vía `HasEmpresaActiva` (`$this->obtenerEmpresaId()`).
- **Local Scopes reales:** únicamente `ProductoSerial::{disponible, porEmpresa}` y `Venta::{validas, conVentaNeta}`.
- **Hooks de modelo:** únicamente `User::booted()` (`deleting` lanza `Exception` si `$user->cajaTurnos()->exists()`).
- **Estilo de casts:** 29 modelos usan `protected function casts(): array` y 10 modelos legacy usan `protected $casts` (`CuentaPorCobrar`, `CuentaPorCobrarAbono`, `DevolucionVenta`, `DevolucionVentaDetalle`, `RecepcionBorrador`, `RecepcionMotoBorrador`, `Secuencia`, `Venta`, `VentaDetalle`, `VentaEnEspera`, `VentaPago`).

## 2. Alcance multi-empresa de los 40 modelos

| Alcance | Cantidad | Tablas / Modelos |
|---|---:|---|
| **Tenant (`empresa_id` directo)** | 27 + pivot | `almacenes`, `cajas`, `caja_movimientos`, `caja_turnos`, `categorias`, `cuentas_por_cobrar`, `cuentas_por_pagar`, `devoluciones_venta`, `empresa_monedas`, `kardex`, `liquidaciones_comision`, `modelos_motos`, `motos`, `movimientos_inventario`, `productos`, `producto_codigos_barra`, `producto_seriales`, `proveedores` *(nullable en migración)*, `recepciones`, `recepciones_borradores`, `recepcion_motos`, `recepcion_motos_borradores`, `secuencias`, `servicios`, `vendedores`, `ventas`, `ventas_en_espera` + pivote `empresa_user`. |
| **Hijas (sin `empresa_id`, heredan por FK)** | 9 | `cuentas_por_cobrar_abonos` (`cuenta_por_cobrar_id`), `cuentas_por_pagar_abonos` (`cuenta_por_pagar_id`), `devolucion_venta_detalles` (`devolucion_venta_id`), `producto_proveedores` (`producto_id`/`proveedor_id`), `producto_stock_almacenes` (`producto_id`/`almacen_id`), `recepcion_detalles` (`recepcion_id`), `recepcion_moto_detalles` (`recepcion_moto_id`), `venta_detalles` (`venta_id`), `venta_pagos` (`venta_id`). |
| **Globales (sin `empresa_id`)** | 4 + Spatie | `empresas` (raíz tenant), `users` (N:M vía `empresa_user`), `clientes` (`cedula VARCHAR(10) UNIQUE` global), `metodos_pago` (`es_efectivo`), tablas Spatie (`teams => false`) y tablas base Laravel. |

## 3. Enums y valores de estado reales en MySQL

| Tabla.Columna | Tipo BD | Default | Valores reales / observaciones |
|---|---|---|---|
| `ventas.estado` | `enum` | `'completada'` | `'completada'`, `'anulada'`, `'devuelta_parcial'`, `'devuelta_total'` |
| `ventas.tipo_venta` | `enum` | `'detal'` | `'detal'`, `'mayor'` |
| `ventas.condicion_pago` | `enum` | `'contado'` | `'contado'`, `'credito'`, `'mixto'` |
| `ventas.comision_estado` | `varchar(20)` | `'pendiente'` | `'pendiente'`, `'pagada'`, `'sin_comision'` |
| `venta_detalles.tipo_item` | `varchar(30)` | `'producto'` | `'producto'`, `'servicio'`, `'moto'` |
| `ventas_en_espera.tipo_venta` | `enum` | `'detal'` | `'detal'`, `'mayor'` (sin columna `estado`; se elimina al facturar o descartar) |
| `devoluciones_venta.tipo_reembolso` | `varchar(30)` | `'sin_reembolso'` | `sin_reembolso`, `efectivo`, `transferencia`, `otro_metodo`, `metodo_original`, `credito`, `credito_cliente`, `credito_favor`, `nota_credito`, `saldo_cxc` |
| `recepciones.estado` / `recepcion_motos.estado` | `enum` | `'procesada'` | `'procesada'`, `'anulada'` |
| `recepciones.tipo_documento` / `recepcion_motos.tipo_documento` | `enum` | `'factura'` | `'factura'`, `'nota_entrega'`, `'guia_despacho'`, `'orden_compra'` |
| `recepciones.condicion_pago` / `recepcion_motos.condicion_pago` | `enum` | `'contado'` | `'contado'`, `'credito'` |
| `recepcion_moto_detalles.tipo_item` | `enum` | `'moto'` | `'moto'`, `'producto'` (recepción mixta) |
| `motos.estado` | `enum` | `'disponible'` | `'disponible'`, `'reservada'`, `'vendida'`, `'en_mantenimiento'`, `'anulada'` |
| `producto_seriales.estado` | `enum` | `'disponible'` | `'disponible'`, `'reservado'`, `'vendido'`, `'en_garantia'`, `'devuelto'` |
| `productos.tipo` | `enum` | `'producto'` | `'producto'`, `'servicio'` (`ProductoClass` fuerza `'producto'`; servicios usan tabla `servicios`) |
| `caja_turnos.estado` | `enum` | `'abierta'` | `'abierta'`, `'cerrada'` *(femenino: nunca `'abierto'`)* |
| `caja_movimientos.tipo` | `enum` | `'egreso'` | `'ingreso'`, `'egreso'` |
| `caja_movimientos.documento_tipo` | `varchar(50)` | `NULL` | `'venta'`, `'devolucion_venta'`/`'devolucion'`, `'anulacion_venta'`/`'anulacion'`, `'liquidacion_comision'`, o `NULL` (manuales) |
| `cuentas_por_cobrar.estado` / `cuentas_por_pagar.estado` | `varchar(20)` / `enum` | `'pendiente'` | `'pendiente'`, `'parcial'`, `'pagada'`, `'anulada'` |
| `movimientos_inventario.tipo` | `varchar(50)` | — | `'traslado'`, `'ajuste_entrada'`, `'ajuste_salida'` |
| `kardex.tipo_movimiento` | `varchar(50)` | — | `'entrada_recepcion'`, `'anulacion_recepcion'`, `'salida_venta'`, `'anulacion_venta'`, `'traslado_salida'`, `'traslado_entrada'`, `'ajuste_positivo'`, `'ajuste_negativo'` |
| `kardex.documento_tipo` | `varchar(50)` | — | `'recepcion'`, `'recepcion_moto'`, `'venta'`, `'movimiento_inventario'` |
| `secuencias.tipo` | `varchar(30)` | — | `'venta'`, `'numero_control'` (alias `'control'`), `'devolucion'`, `'liquidacion_comision'` |

## 4. Esquema Bimonetario, Tasas y Costeo
- **Tasas por empresa (`empresa_monedas`):** `UNIQUE(empresa_id, codigo)`, `tasa_cambio` (`decimal(16,4)`), `es_principal` (`bool`), `ultima_actualizacion_tasa` (`timestamp`). No existen tablas globales de monedas ni tasas.
- **ALERTA CRÍTICA (`Empresa`):** NO existe columna ni accessor `$empresa->tasa_usd`, ni tampoco `$empresa->nombre_comercial` (la columna real es `empresas.nombre`). Leer `$empresa->tasa_usd` devuelve `null` y dispara fallbacks silenciosos a `1.0`.
- **Recepciones (`recepciones`, `recepcion_motos`):** guardan `moneda_documento` (`USD`/`VES`), `tasa_compra`, `tasa_venta`, `tasa_cambio`. La tabla `empresas` incluye `usar_formula_costo_tc_menor` (`bool`, configurable solo por `SuperAdmin`).
- **Costeo:** estrictamente de **último costo** (no existe promedio ponderado). Al procesar una recepción se actualizan los precios del producto y `producto_proveedores.ultimo_costo_usd/bs`, guardando los valores previos en `recepcion_detalles.*_anterior_*`.
- **Variantes y seriales:** `productos` tiene `maneja_variantes` (`bool`), `atributos_variantes` (`json`/`array`) y `maneja_seriales` (`bool`).
- **IGTF:** `productos`, `servicios` y `ventas` poseen columnas `aplica_igtf`/`igtf_porcentaje`/`igtf_monto_*`, pero están inertes (nunca se calculan en `VentaClass`).

## 5. Índices Únicos, Integridad Referencial y Trampas de BD
- **Únicos reales en BD (solo 11 fuera de PKs y Spatie):** `users(email)`, `clientes(cedula)`, `empresa_user(user_id, empresa_id)`, `empresa_monedas(empresa_id, codigo)`, `cajas(empresa_id, nombre)`, `modelos_motos(empresa_id, referencia)`, `secuencias(empresa_id, tipo)`, `vendedores(empresa_id, documento)`, `vendedores(empresa_id, user_id)`, `ventas(empresa_id, codigo)`, `ventas(empresa_id, numero_control)`, `devoluciones_venta(empresa_id, codigo)`, `liquidaciones_comision(empresa_id, codigo)`.
- **Claves SIN `UNIQUE` en BD (riesgo de concurrencia):** `motos(empresa_id, numero_niv/chasis/motor)` (solo `INDEX`), `producto_seriales(empresa_id, numero_serial)` (solo `INDEX`), `producto_stock_almacenes(producto_id, almacen_id)`, `productos(empresa_id, codigo_interno)`, `servicios(empresa_id, codigo)`, `producto_codigos_barra(empresa_id, codigo_barra)`, `recepciones(empresa_id, codigo)`, `recepcion_motos(empresa_id, codigo)`, `movimientos_inventario(empresa_id, codigo)`, `proveedores(empresa_id, rif)`, `empresas(rif)`.
- **Riesgos `ON DELETE CASCADE`:** `caja_movimientos.user_id`, `liquidaciones_comision.vendedor_id`, `caja_turnos.caja_id`, `devoluciones_venta.venta_id`, `cuentas_por_cobrar.venta_id`. (Solo `caja_turnos.user_id` pasó a `RESTRICT`.)
- **Acoplamiento MySQL 8:** `Secuencia::maximoEnTablaOrigen()` usa `REGEXP_SUBSTR` y `REGEXP_REPLACE` en `selectRaw`, incompatible con SQLite.

## 6. Motor de Impresión por Tenant, CLI y PWA
- **Impresión por tenant (`app/Service/Empresa/DocumentoImpresionClass.php`):**
  - Prioridad de plantilla de factura carta: `Sistema.impresiones.empresas.empresa_{$empresaId}.factura` → `Sistema.pages.empresa.factura-carta` (si `maneja_motos`) → `Sistema.impresiones.facturas.comercial_clasica`.
  - **Ticket térmico 80mm:** `Sistema/pages/empresa/ticket-venta.blade.php` (`Sistema/impresiones/ticket.blade.php` es huérfano).
  - **Hoja de Garantía:** `Sistema/impresiones/garantias/hoja-garantia.blade.php` (`/pos/garantia/{id}` y `/pos/garantia-pdf/{id}`).
  - **Nota:** `DocumentoImpresionClass::obtenerConfiguracion()` actualmente retorna configuración estática hardcoded con logo fijo `estilos/imgPropio/logo.png`.
- **Importación CLI:** `app/Console/Commands/ImportarProductosJsonCommand.php` importa productos desde JSON; **trampa:** sobrescribe `ProductoStockAlmacen` directo sin escribir en `kardex` y pasa columna inexistente `es_principal` a `Almacen::create()`.
- **PWA y Proxy:** soporte PWA en `Sistema/components/pwa-head.blade.php` y `pwa-scripts.blade.php`, y `trustProxies` en `bootstrap/app.php`.

## 7. Trampas y Discrepancias de Modelos Verificadas
1. **Columnas fantasma en `::create()` (descartadas silenciosamente):** `RecepcionClass.php:474-482` pasa `precio_*_con_iva_*` a `RecepcionDetalle::create()` y `L499-501` pasa `costo_unitario_usd/bs` y `fecha_ingreso` a `ProductoSerial::create()` (ninguna existe en esas tablas).
2. **Desalineación FormRequest vs ENUM MySQL:** `Moto\ActualizarRequest.php:69` admite `'mantenimiento'` y `'garantia'` (BD solo acepta `'en_mantenimiento'`). `Producto\CrearRequest.php:127` y `ActualizarRequest.php:126` admiten `'en_mantenimiento'` para `producto_seriales.estado` y omiten `'en_garantia'`/`'devuelto'`.
3. **`User::vendedor()` (`app/Models/User.php:122-125`):** definida como `HasOne`, pero un usuario puede ser vendedor en varias empresas (`UNIQUE(empresa_id, user_id)`). Filtrar siempre con `->where('empresa_id', $empresaId)->first()`.
4. **`Producto::getStockTotalAttribute()` (`app/Models/Producto.php:129-136`):** ejecuta `$this->stockAlmacenes()->sum('cantidad_actual')` en cada acceso (N+1 en listados).
5. **`CuentaPorPagar` de `RecepcionMoto`:** `cuentas_por_pagar.recepcion_id` apunta solo a `recepciones.id`; las CXP creadas desde `RecepcionMotoClass` guardan `recepcion_id = null`.
6. **`recepciones` vs `recepcion_motos`:** `recepciones` carece de `subtotal_bs` (solo tiene `subtotal_usd`), mientras `recepcion_motos` tiene ambos.
7. **`clientes.cedula`:** `VARCHAR(10) UNIQUE` en BD mientras los Requests validan `max:20` (RIFs de 12 chars como `J-12345678-9` fallan en SQL).

# Mapa de pantallas: qué acciones tiene cada una

Leyenda: ✅ vive aquí · 🔗 solo enlace/atajo · ❌ no debe estar. Permisos entre paréntesis. "Estado" = condición del documento para mostrar el botón.

## 1. Pantallas de operación

### Punto de Venta (POS) — `pos.acceso`
Hogar de: **armar venta, preventas, cobrar (facturar)**.

| Acción | Quién / permiso | Notas |
|---|---|---|
| Buscar/escanear ítem, carrito, descuento por renglón | `pos.acceso` (descuento: `ventas.descuentos`) | *(Deuda UI: inputs de descuento especial `$`/`%` en `pos.blade.php:1627` sin `@can('ventas.descuentos')`)* |
| Seleccionar cliente / crear cliente rápido | `pos.acceso` | Atajo a Clientes *(Deuda: ruta `/guardar-cliente-rapido` sin `clientes.crear`)* |
| Elegir vendedor | `pos.acceso` si `maneja_vendedores` | Vendedor-usuario: fijo en sí mismo |
| Guardar preventa | `pos.preventa` o `ventas.crear` | |
| Recuperar / eliminar preventa | dueño o `ventas.crear` | Vendedor: solo propias |
| **Cobrar / facturar** | `ventas.crear` | Vendedor puro **no ve** el botón Cobrar *(Deuda UI: `#btnCobrarPos` y Quick Cash `pos.blade.php:832-851` ocultos solo vía JS, sin `@can('ventas.crear')`)* |
| Elegir caja (admin) | `ventas.crear` + admin | Selector obligatorio en barra superior (D6) |
| Imprimir ticket / carta / garantía tras cobrar | `pos.acceso` | *(Deuda: `/pos/imprimir*`, `/descargar-pdf*` y `/garantia*` aún exigen `pos.acceso` en vez de `ventas.ver`)* |
| Ver estado del turno propio | `cajas.ver` | Solo lectura |
| 🔗 Corte X de mi turno | `cajas.arqueo` | Atajo de solo lectura *(Deuda: `pos.blade.php:594,1891` duplica modal `#modalCorteXPos` sin `@can('cajas.arqueo')`)* |
| ❌ Devolución / Anulación | — | Vive en Facturas |
| ❌ Cierre Z | — | Vive en Cajas y Turnos |
| ❌ Movimientos de caja (ingreso/egreso) | — | Vive en Cajas y Turnos |
| ❌ Aperturar turno | — | Vive en Cajas y Turnos *(Deuda: `pos.blade.php:1825` aún conserva `modalAperturaTurnoPos` duplicado)* |
| ❌ Reimprimir factura histórica (F8) | — | Vive en Facturas *(Deuda: `pos.blade.php:604,1680` aún tiene modal sin `@can('ventas.ver')`)* |

### Consultor de Precios — `consultor.ver`
Solo lectura: buscar y mostrar precio. Sin acciones. Costos ocultos sin permiso. *(Deuda UI: enlace rápido en `header.blade.php:97` visible sin `@can('consultor.ver')`.)*

## 2. Pantallas de administración y supervisión

### Facturas (Historial) — `ventas.ver`
Hogar de: **consultar, reimprimir, anular, devolver**.

| Acción | Permiso | Estado requerido |
|---|---|---|
| Filtrar, KPIs, ver detalle (pestañas Pagos, Devoluciones, CXC, Comisión) | `ventas.ver` | cualquiera |
| Reimprimir ticket / carta / garantía | `ventas.ver` | cualquiera *(Deuda ruta: `/pos/imprimir*` pide `pos.acceso`)* |
| **Anular** | `ventas.anular` | `completada`, `devuelta_parcial` *(**Bug crítico P-50:** `modalAnularFactura` en `facturas.blade.php:243-291` carece de `<form id="formAnularFactura">` interno)* |
| **Devolver** (parcial/total) | `ventas.anular` | `completada`, `devuelta_parcial` |
| Ver devoluciones y anulación (motivo, usuario, monto) | `ventas.ver` | si existen |
| 🔗 Ir a CXC de la factura / Ir al POS | `cxc.ver` / `pos.acceso` | *(Deuda UI: botón "Ir al POS" `facturas.blade.php:13` sin `@can('pos.acceso')`)* |
| ❌ Crear factura | — | POS |

### Cajas y Turnos — `cajas.ver`
Hogar de: **catálogo de cajas, turnos, Corte X, Cierre Z, movimientos**.

| Acción | Permiso | Notas |
|---|---|---|
| CRUD de cajas | `cajas.crear/editar/eliminar` | *(Deuda JS: botones Editar/Eliminar en `caja.js:99-111` no validan `cajas.editar`/`cajas.eliminar`)* |
| Aperturar turno (asignar cajero, fondo) | `cajas.aperturar` | Admin |
| Registrar ingreso/egreso menor | `cajas.movimientos` | Cajero: su turno *(Deuda JS: `caja.js:295-315` solo verifica dueño/admin)* |
| Ver movimientos del turno (incluye vuelto, reembolsos) | `cajas.ver` | |
| Corte X (ver/imprimir) | `cajas.arqueo` | Cajero: su turno *(Deuda UI: `#btnBannerCorteX` `caja.blade.php:68` sin `@can('cajas.arqueo')`; `modalCorteX` manual)* |
| **Cierre Z** | `cajas.cerrar` | Cajero: suyo y a ciegas; Admin: cualquiera *(Deuda UI: `#btnBannerCerrarZ` `caja.blade.php:71` sin `@can('cajas.cerrar')`)* |
| Historial de turnos, reimprimir Z | `cajas.ver`/`cajas.arqueo` | |
| ❌ Facturar | — | POS |

### Cuentas por Cobrar — `cxc.ver`
Hogar de: **abonos a clientes**.

| Acción | Permiso | Notas |
|---|---|---|
| Ver deuda por cliente y por factura | `cxc.ver` | |
| Abonar a factura / abono general | `cxc.abonar` | Exige turno abierto; con `@can` en los botones |
| Imprimir ticket de abono | `cxc.ver` | |
| 🔗 Ir a la factura origen | `ventas.ver` | |
| ❌ Crear crédito | — | Nace al facturar en POS |

### Cuentas por Pagar — `cxp.ver`
Ver deuda por proveedor, abonar (`cxp.abonar` — específico y FIFO), ticket. 🔗 a la recepción origen. ❌ crear deuda (nace en Recepción). *(Deuda UI: `modalAbonarFactura`/`modalAbonoGeneral` en `cxp.blade.php:263,341` y botón de fila en `cxp.js:341` sin `@can('cxp.abonar')`.)*

### Vendedores — `vendedores.ver` (solo si `maneja_vendedores`)
Hogar de: **catálogo de vendedores y liquidación de comisiones**.

| Acción | Permiso |
|---|---|
| CRUD vendedor, % comisión, vincular usuario | `vendedores.crear/editar/eliminar` |
| Pestaña **Comisiones**: ver pendientes por vendedor | `vendedores.ver` |
| **Liquidar comisiones** | `vendedores.liquidar` |
| 🔗 Ir al reporte de ventas por vendedor | `reportes.vendedores` |

### Usuarios y Roles — `usuarios.ver`
CRUD usuarios, asignar rol (SuperAdmin/Admin/Operador/**Vendedor**), empresas y permisos. Vincular vendedor se hace desde **Vendedores**, no aquí.

### Clientes (globales) — `clientes.ver`
CRUD. El POS tiene atajo de creación rápida con el mismo servicio. Sin acciones de venta.

### Métodos de Pago (globales) — SuperAdmin
CRUD con `es_efectivo`. Nada más.

### Empresas / Configuración
Empresas (`role:SuperAdmin`): flags `maneja_motos`, `maneja_vendedores`. Configuración (`configuracion.ver`/`configuracion.editar`): perfil de empresa, tasas (`empresa_monedas`) y `usar_formula_costo_tc_menor` (solo SuperAdmin). *(Deuda UI: botones Guardar en `configuracion.blade.php:198,297` sin `@can('configuracion.editar')`, y switches `maneja_motos`/`maneja_vendedores` editables ahí sin guard SuperAdmin.)*

## 3. Inventario y compras

| Pantalla | Hogar de | No debe tener |
|---|---|---|
| Productos | CRUD (5 pestañas: General, Variantes/Seriales, Precios/Costos, Códigos Barra, Proveedores), ficha | ajustes de stock (viven en Kardex) |
| Servicios / Categorías / Almacenes | CRUD | — |
| Kardex | Consulta, **ajuste de stock** (`inventario.ajustar_stock`), **traslado** (`inventario.traslados`), comprobante | recepciones, ventas |
| Motos & Seriales | 2 pestañas: Modelos (`/modelos-motos/*`, `motos.crear/editar/eliminar`) y Motos (`motos.ver/editar/eliminar`), ficha, cambiar estado *(Deuda UI: `#btnEditarDesdeFicha` `moto.blade.php:133` sin `@can('motos.editar')`)* | recepción de lote (vive en Recepción de Motos) |
| Recepción Mercancía / Recepción Motos | Crear recepción (Recepción Motos es **mixta**: motos + productos, fletes + `incluir_flete_en_factura`), borradores, **anular**, imprimir (`compras.recepcion`/`motos.recepcion`) | abonar deuda (vive en CXP) |
| Proveedores | CRUD (scoped por empresa) | — |

## 4. Informes (solo lectura)

| Pantalla | Contenido |
|---|---|
| Panel Principal | KPIs y alertas, enlaces a la pantalla dueña. Sin acciones de negocio. |
| Centro de Reportes | **10 reportes** (vista previa, PDF, CSV): Ventas/Ingresos, Flujo de caja, Créditos, Rentabilidad, Libro de ventas, Inventario, **Stock por Almacenes**, Cuadre diario, Devoluciones/Anulaciones, Vendedores. *(Deuda UI: tarjeta Vendedores `reportes.blade.php:403` no verifica `$manejaVendedores`.)* |
| Ventas por Vendedor | Venta neta, comisión ganada/pagada/pendiente. Solo lectura (la liquidación está en Vendedores). *(Deuda UI: botón "Catálogo de Vendedores" `reporte-vendedores.blade.php:35` sin `@can('vendedores.ver')`.)* |

## 5. Atajos permitidos (lista cerrada)

1. POS → crear cliente rápido (Clientes).
2. POS → Corte X de mi turno (Cajas, solo lectura).
3. POS/Recepciones → creación rápida de proveedor/producto/modelo (mismos servicios que su pantalla dueña).
4. Facturas ↔ CXC (enlaces cruzados).
5. Panel/Reportes → enlace al documento origen.
6. Vendedores → enlace al reporte de vendedores.

Cualquier otra duplicación se considera brecha.

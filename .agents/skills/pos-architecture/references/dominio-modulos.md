# Dominio: flujo del negocio y contratos entre módulos

## 1. Arranque del sistema
- Si no existe SuperAdmin activo ni Empresa, el middleware `VerificarConfiguracionInicial` (grupo `web` en `bootstrap/app.php`) redirige todo a `/configuracion-inicial` (excluye `estilos/*`, `storage/*`, `build/*`, `favicon.ico`, `configuracion-inicial*`).
- Asistente en una sola `DB::transaction`: (1) Empresa Matriz (nombre comercial, razón social, RIF `J-/V-/G-/E-`, teléfono, correo, dirección, logo, switch `maneja_motos`); (2) SuperAdmin (cédula en `name`, email, nombre, apellido, clave ≥ 8); (3) Métodos de pago iniciales. Luego loguea al SuperAdmin y fija `session(['empresa_activa_id' => $empresa->id])`.
- Flags por empresa: `maneja_motos` (muestra Recepción de Motos y Motos & Seriales en el sidebar), `maneja_vendedores` (activa vendedores/comisiones) y `usar_formula_costo_tc_menor` (solo `SuperAdmin` en `/configuracion`, habilita fórmula de costo USD cuando `tasa_compra < tasa_venta`).

## 2. Mapa de entidades
```
EMPRESAS (raíz multi-tenant)
 ├─ USUARIOS & ROLES (Spatie + empresa_user: SuperAdmin, Admin, Operador, Vendedor)
 ├─ EMPRESA_MONEDAS (tasas por empresa; USD principal + monedas locales)
 ├─ ALMACENES (bodega, depósito, piso de venta)
 ├─ CATEGORIAS ─ PRODUCTOS (variantes + seriales) ─ PRODUCTO_PROVEEDORES ─ PROVEEDORES
 │     ├─ PRODUCTO_CODIGOS_BARRA (N por producto)
 │     ├─ PRODUCTO_STOCK_ALMACENES (stock físico por almacén con lockForUpdate)
 │     ├─ PRODUCTO_SERIALES (seriales individuales: disponible, reservado, vendido, en_garantia, devuelto)
 │     └─ Fiscal: IVA (16%/8%/0%) (IGTF inerte / en desarrollo)
 ├─ SERVICIOS (tabla propia `servicios` con IVA; sin stock)
 ├─ MODELOS_MOTOS ─ MOTOS (seriales N.I.V./chasis/motor; estado propio sin Kardex)
 ├─ RECEPCIONES / RECEPCION_MOTOS (motos y/o productos mixta) → stock/Kardex/motos + CXP (si crédito)
 ├─ TRASLADOS → doble asiento Kardex (traslado_salida / traslado_entrada)
 ├─ AJUSTES → ajuste_positivo / ajuste_negativo
 ├─ POS/FACTURAS → descuenta stock + Kardex (+ comisión vendedor) + CXC (si crédito)
 ├─ SECUENCIAS (tabla atómica con lockForUpdate para venta, numero_control, devolucion, liquidacion_comision)
 ├─ KARDEX (libro mayor inmutable de movimientos valorados)
 ├─ CAJAS & TURNOS (apertura, arqueo, corte X, cierre Z a ciegas, caja_movimientos)
 ├─ METODOS DE PAGO · CLIENTES (globales) · VENDEDORES (catálogo tenant)
 └─ CREDITOS (CXC clientes con abonos en turno; CXP proveedores con abono específico/FIFO)
```

## 3. Contratos por módulo
1. **Empresas:** entidad maestra; todo se acota por `empresa_id`. Flags `maneja_motos`, `maneja_vendedores` y `usar_formula_costo_tc_menor`.
2. **Productos & Servicios:** `ProductoClass` fuerza `productos.tipo = 'producto'`; los servicios residen en su tabla propia `servicios` (sin stock/almacén, precio bidireccional USD↔Bs). La tabla `productos` identifica el ítem con `codigo_interno` (SKU), soporta `maneja_variantes` (`atributos_variantes` JSON) y `maneja_seriales`; los códigos de barra residen en `producto_codigos_barra.codigo_barra` (**no** existe columna `codigo_barra` en `productos`). Unidades: `unidad, kilo, gramo, litro, bulto, caja, paquete, metro`. Fiscal: `aplica_iva`+`iva_porcentaje` (IGTF inerte). Precios: **último costo** (sin promedio ponderado), detal, mayorista.
3. **Recepción de mercancía:** wizard de 2 fases (cabecera fiscal/proveedor/condición y `tasa_compra`/`tasa_venta`; renglones, costos, márgenes con `CalculosCompra`, resumen). Aplica `usar_formula_costo_tc_menor` en USD cuando `TC < TV`, recuerda `ultimo_margen_detal/mayorista`, vincula `producto_proveedores`, imprime `/recepciones/{id}/imprimir` y asienta Kardex `entrada_recepcion`. Si es a crédito, crea registro en `cuentas_por_pagar`.
4. **Modelos de Motos, Motos y Recepción de Motos / Mixta:** catálogo `modelos_motos` (`/modelos-motos/*`) + `motos` por lote con seriales únicos por empresa (`numero_niv`, `numero_chasis`, `numero_motor`, `certificado_origen`, `placa`). `RecepcionMotoClass` soporta recepción **mixta** (`tipo_item: 'moto' | 'producto'`), fletes unitarios + switch `incluir_flete_en_factura` y validación de cuadre exacto contra `monto_bruto_usd`. Estados de moto en BD: `disponible`, `reservada`, `vendida`, `en_mantenimiento`, `anulada`.
5. **Traslados:** movimiento atómico entre almacenes con doble asiento Kardex (`traslado_salida` en origen y `traslado_entrada` en destino), actualizando la ubicación física de seriales y productos con `lockForUpdate`.
6. **POS y facturación:** búsqueda por SKU, código de barras, variante o serial; descuenta del almacén de despacho; cálculo en vivo de subtotal, IVA, descuento porcentual o descuento especial fijo `descuento_usd` y total; pagos mixtos multimoneda; preventas en espera (`ventas_en_espera`); impresión por tenant (`DocumentoImpresionClass`: plantilla `empresa_{id}` / `factura-carta` / `comercial_clasica`, ticket 80mm y Hoja de Garantía `/pos/garantia/{id}`); Kardex `salida_venta`. Correlativos atómicos con `Secuencia::siguiente` (`VEN-XXXXX` y `00-XXXXXXXX`) bajo cerrojo pesimista e índices únicos. Vueltos en efectivo generan `egreso` en `caja_movimientos`.
7. **Anulación de factura (`POST /facturas/{id}/anular`):** con `permission:ventas.anular`; inmutable; repone stock/seriales con `anulacion_venta` en Kardex; anula créditos CXC; anula comisión del vendedor (`comision_monto_usd = 0`, `comision_estado = 'sin_comision'`); registra egreso en el turno de caja abierto actual por devolución del dinero efectivamente cobrado (menos devoluciones previas); motivo obligatorio ($\ge 5$ caracteres) y auditoría completa (`anulada_por_id`, `anulada_at`, `motivo_anulacion`); sello "ANULADA" en ticket e impresión.
8. **Devoluciones de productos (`POST /facturas/{id}/devolver`):** parcial o total con reposición de inventario; reembolso neto proporcional (descontando descuento previo e IVA proporcional al renglón); exige turno abierto y registra egreso con método (`tipo_reembolso`); si la factura tiene CXC con saldo pendiente, primero amortiza el saldo y solo el remanente genera salida de dinero; recalcula comisión del vendedor según venta neta remanente.
9. **Ajustes de inventario:** diferencias de conteo registradas como `MovimientoInventario` con código `AJU-XXXXX` y asientos `ajuste_positivo` o `ajuste_negativo`.
10. **Cuentas por Pagar (CXP):** registro automático desde recepciones a crédito. Soporta abonos a factura individual (`abonarFacturaEspecifica`) y abonos generales por proveedor mediante algoritmo **FIFO** (`abonarGeneralDeuda`, liquidando facturas desde la más antigua con `lockForUpdate`).
11. **Cuentas por Cobrar (CXC):** registro automático desde ventas con saldo pendiente. Exige turno de caja abierto para percibir abonos (`cuentas_por_cobrar_abonos`), actualizando concurrentemente el saldo de la cuenta y de la factura ligada, e integrándose al arqueo del turno.

## 4. Cajas, turnos, vendedores y roles
- **Roles reales del sistema:**
  - `SuperAdmin`: raíz global; único con bypass por rol. Gestiona empresas y métodos de pago globales.
  - `Admin`: gestiona sus empresas asignadas (usuarios, catálogos, cajas, vendedores, reportes). Puede facturar eligiendo cualquier caja abierta.
  - `Operador`: rol base con permisos asignados por usuario (ej. Cajero: `pos.acceso, ventas.crear, cajas.ver, cajas.movimientos, cajas.arqueo, cxc.ver, cxc.abonar`). Cierre Z a ciegas de su propio turno.
  - `Vendedor`: rol asignable desde la UI para asesores comerciales; solo preventa (`pos.acceso, pos.preventa, reportes.vendedores, consultor.ver`). No cobra, no factura, no anula; solo ve y elimina sus propias preventas.
- **Vendedores y Comisiones:** catálogo por `empresa_id` (`tipo_documento`, `documento`, `nombre`, `telefono`, `correo`, `comision_porcentaje`), vínculo opcional a `users.id` con unicidad `(empresa_id, user_id)`. La comisión se **congela** al facturar sobre el subtotal neto sin IVA. Liquidación de comisiones con `permission:vendedores.liquidar` y egreso opcional en caja.
- **Exclusividad de turnos:** un cajero solo puede tener 1 turno abierto por empresa; una caja física solo 1 turno abierto.
- **Corte X** (`/cajas/turnos/{id}/reporte-x` · `imprimir-x`): auditoría en vivo sin cerrar. **Cierre Z** (`/cajas/turnos/{id}/cerrar` · `imprimir-z`): conteo físico (`monto_cierre_usd/bs`), diferencia (Exacto/Sobrante/Faltante), ticket con firmas. Cajero a ciegas; Admin/SuperAdmin ven esperado.
- **POS:** exige turno abierto, incluye atajo de auditoría Corte X (el Cierre Z vive exclusivamente en Cajas y Turnos) y atribuye vendedor en el cajón de cobro.

## 5. Borradores de recepciones (productos y motos)
1. Autoguardado local con debounce de 500ms en `localStorage` (`draft_recepcion_producto` / `draft_recepcion_moto`).
2. Borradores en servidor (`recepciones_borradores`, `recepcion_motos_borradores`): `GET /recepciones*/borradores`, `POST .../borradores` (`datos_json`), `GET .../borradores/{id}`, `DELETE .../borradores/{id}`.
3. UI: badge contador en `Borradores Guardados` (`badgeConteoBorradores`), barra `#alertaBorradorDetectado` (Restaurar/Descartar), botón "Guardar Borrador" y modal `<x-modal id="modalBorradores...">`.
4. Al confirmar: `RecepcionMotoClass::guardar` borra el borrador en BD dentro de la transacción (`borrador_id`); en `RecepcionClass` el borrador de BD se borra hoy vía un segundo request `DELETE` desde `recepcion.js`.

## 6. Centro de reportes (`/reportes`)
10 reportes disponibles (JSON/vista previa, PDF y CSV): **Ventas/Ingresos**, **Flujo de Caja**, **Créditos CXC/CXP**, **Rentabilidad**, **Libro de Ventas (sin IGTF)**, **Inventario (valorización)**, **Stock por Almacenes** (filtros por almacén, categoría, producto y solo con stock), **Cuadre Diario**, **Devoluciones y Anulaciones**, y **Vendedores y Comisiones**.

## 7. Consultor de precios (`/consultor-precios`)
Modo kiosco independiente (`consultor-layout.blade.php`, sin sidebar ni navegación), protegido con `permission:consultor.ver`, oculta costos (`precio_costo_usd/bs`), tema oscuro/claro persistido en `localStorage` (`kiosk_theme_consultor`), foco perpetuo con pitidos Web Audio (1450Hz acierto, 220Hz no encontrado), escaneo continuo sin bloqueo, precios USD/Bs con tasa BCV e IVA, fuentes adaptativas (`clamp()`) para montos largos.

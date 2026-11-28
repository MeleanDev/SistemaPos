# Backlog de implementación (para otra IA)

Reglas: un ítem a la vez, en orden. Antes de cada uno: activar `pos-architecture` + leer el reference de `pos-flujos` indicado. Después: Pint + test específico (`php artisan test --compact --filter=...`), y marcar el estado aquí. **No `migrate:fresh`, no sembrar datos, no cambiar dependencias.** Migraciones nuevas solo aditivas.

Estados: ⏳ pendiente · 🔄 en curso · ⚠️ parcial / aceptado con riesgo · ✅ hecho.

## Fase 0 — Seguridad del trabajo
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-00 | Aislar BD de tests: `.env.testing` o SQLite en memoria en `phpunit.xml`; pasar a `RefreshDatabase` solo sobre BD de test. **Preguntar al usuario** antes de tocar `phpunit.xml`. | Los tests siguen usando la BD real (`mysql` `datavault`) con `DatabaseTransactions`, pero **12 archivos de test invocan `$this->seed(...)`** dentro de la transacción (y `Secuencia::maximoEnTablaOrigen` usa SQL MySQL 8 no compatible con SQLite). | ⚠️ aceptado con riesgo |

## Fase 1 — Dinero e integridad (ref: `flujo-factura.md`, `cajas-turnos.md`)
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-01 | `metodos_pago.es_efectivo` (bool, migración aditiva, default por nombre actual) + UI de métodos de pago. | Arqueo usa el flag, no el texto del nombre. | ✅ |
| B-02 | Registrar **vuelto** como `egreso` en `caja_movimientos` (con método, moneda, documento ligado a la venta). | Test: venta pagada 20 USD de 15 USD → esperado del turno sube solo 15. | ✅ |
| B-03 | Reescribir `CajaClass::calcularReporteTurno` con la fórmula de `cajas-turnos.md` §4; quitar `max(0,…)`; por moneda. | Test con ventas, vuelto, abono, devolución y egreso cuadra al centavo. | ✅ |
| B-04 | Cierre Z: cajero solo su turno y a ciegas; admin cualquiera. Ajustar `caja.js` y endpoint. | `reporteX` oculta `efectivo_esperado_*` pero deja sumandos; `imprimirReporteX` y Dashboard `total_en_caja_usd` aún exponen el esperado al cajero (ver B-54). | ⚠️ parcial |
| B-05 | Facturar: `caja_turno_id` obligatorio; admin elige caja abierta; sin turno → error. Quitar la rama `caja = null`. | Ninguna venta con `caja_turno_id` null; test admin con 0, 1 y 2 cajas abiertas. | ✅ |
| B-06 | Quitar fallbacks `?? 1` (empresa, user, almacén) en `VentaClass`/`KardexClass`. | Sin contexto → excepción clara. | ✅ |
| B-07 | Validaciones de servidor en venta: precio de lista, descuento solo con `ventas.descuentos` (+ tope), almacén/serial/moto/método de pago válidos, stock suficiente (Kardex deja de recortar a 0; lanza excepción). `GuardarVentaRequest` + servicio. | Tests: precio manipulado → 422; sin permiso de descuento → 403/422; sin stock → error y nada persiste. | ✅ |
| B-08 | Correlativos con lock: tabla `secuencias` por empresa/tipo (`venta`, `control`, `devolucion`, `anulacion`) + únicos `(empresa_id, codigo)` y `(empresa_id, numero_control)`. Migración que **no falle** con duplicados existentes (detectar y reportar al usuario antes). | Test concurrente/secuencial sin duplicados; sin recorrer toda la tabla. | ✅ |
| B-09 | **Anulación de factura** (`flujo-factura.md` §4): migración (`anulada_por_id`, `anulada_at`, `motivo_anulacion`), servicio, ruta `POST facturas/{id}/anular` con `permission:ventas.anular`, FormRequest, botón en Facturas con `@can`, sello ANULADA en impresión. | Test: stock repuesto, CXC anulada, comisión 0, egreso en turno actual, no se puede anular dos veces. | ✅ |
| B-10 | **Devolución correcta** (§5): monto neto proporcional (descuento/IVA), `tipo_reembolso` con método, egreso en turno actual, turno abierto obligatorio, recálculo de comisión por monto. | Test con descuento: reembolso = neto proporcional; comisión recalculada. | ✅ |
| B-11 | **Abono CXC** actualiza `ventas.monto_pagado/saldo_pendiente`, exige turno abierto, rechaza sobrepago. | Test: factura refleja el abono; sin turno → error. | ✅ |
| B-12 | Lock (`lockForUpdate`) en motos/seriales/ventas durante facturar, anular y devolver. | Segundo intento sobre la misma moto falla. | ✅ |
| B-13 | FK `caja_turnos.user_id` sin `cascade` (pasar a `restrict`); evitar borrar usuarios con turnos. | Borrar usuario con turnos → error controlado. | ✅ |
| B-14 | Corregir endpoint `devolucionDatos` en `FacturaController`: eliminar proyección de columna inexistente `codigo_barra` en relación `detalles.producto` (la tabla `productos` usa `codigo_interno` y relación `codigosBarra`). | Modal de devolución abre y lista ítems sin error 500 / 1054 Unknown column. | ✅ |

## Fase 2 — Roles y vendedores (ref: `vendedores-comisiones.md`, `roles-acciones.md`)
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-20 | Añadir `pos.preventa` a `permisos_modulos` (padre `pos.acceso`) y al seeder; eliminar `cajas.administrar_todas`. | Aparece en el modal de permisos. | ✅ |
| B-21 | Rol `Vendedor` asignable desde UI (`UsuarioClass::obtenerRolesYEmpresas`) con permisos base. | Crear usuario Vendedor desde pantalla y que solo pueda armar preventas. | ✅ |
| B-22 | Reemplazar `hasRole([...'admin'...])` por permisos (excepto SuperAdmin) en `VentaClass`, `CajaClass`, `PanelPrincipalClass`; `esVendedor` = `pos.preventa` ∧ ¬`ventas.crear`. Ajustar seeder del rol Admin. | Aún quedan ~20 llamadas `hasAnyRole(['SuperAdmin','Admin'])` y `hasRole('Vendedor')` en Services/Controllers/Requests/Blade (ver B-52). | ⚠️ parcial |
| B-23 | Preventas con dueño: vendedor solo ve/elimina las suyas; `vendedor_id` fijo al recuperar. | Test de acceso cruzado. | ✅ |
| B-24 | `unique(empresa_id, user_id)` en `vendedores` (con chequeo previo de duplicados) y respeto de `maneja_vendedores` en rutas/POS/reportes. | Flag apagado → rutas de vendedores 404/403. | ✅ |
| B-25 | `comision_estado` + liquidación de comisiones (`vendedores.liquidar`), egreso opcional en caja. | Backend funcional y testeado, pero `VendedorController::catalogos:47` busca `estado = 'abierto'` en vez de `'abierta'` dejando turnos vacíos en UI (ver B-55). | ⚠️ parcial |
| B-26 | Rol/permiso de vendedor propio en reportes: filtrar por `vendedor_id` propio siempre que no tenga `reportes.vendedores` global. | Vendedor con `reportes.ver` no ve ajenos. | ✅ |

## Fase 3 — Reportes (ref: `reportes.md`)
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-30 | Crear fuente única de venta neta (scope/clase) y migrar Panel, Ingresos, Rentabilidad, Vendedores (UI/PDF/CSV) y Z. | Criterios globales 1-3 de `reportes.md` con tests. | ✅ |
| B-31 | Panel: CXC/CXP incluyen `pendiente + parcial`. | Mismo número que reporte de Créditos. | ✅ |
| B-32 | Nuevos reportes: Cuadre diario, Devoluciones/Anulaciones, Flujo de caja, Libro de ventas (sin IGTF). | Vista previa, PDF y CSV coinciden. | ✅ |
| B-33 | Dividir permisos de reportes (`financieros`, `inventario`) en seeder + `UsuarioClass` + sidebar + rutas. | Cajero sin acceso a rentabilidad. | ✅ |

## Fase 4 — Estándares y documentación
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-40 | Limpiar `setup.js` (1 `$.ajax`, 3 `window.x=`, comentarios), `dashboard.js` (`$.ajax`), `usuario.js` (`window.x=`). | Checklist JS de `pos-architecture` en verde. | ✅ |
| B-41 | Permisos en `panel-principal` y `consultor-precios*`; ocultar costos al que no tenga permiso. | `consultor-precios*` listo; `panel-principal*` sigue solo con `auth` (filtra internamente en `PanelPrincipalClass`). | ⚠️ parcial |
| B-42 | Corregir `pos-architecture`: `dominio-modulos.md`, `permisos.md` y el tracker de `protocolo-refactor.md` (estados honestos). | Docs coinciden con el código. | ✅ |
| B-43 | Tests de regresión por flujo (factura, anulación, devolución, abono, arqueo, comisión, permisos por rol). | Suite verde; pedir al usuario correr la completa. | ✅ |

## Fase 5 — Hallazgos de Auditoría Integral (priorizados)

### 5A. Seguridad y Aislamiento Multi-Empresa
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-50 | Cerrar IDOR cross-tenant en `RecepcionMoto\CrearRequest` (`exists:` con `empresa_id`), `GuardarBorradorRequest`, `Producto\CrearRequest/ActualizarRequest` (`proveedores.*`), `CuentaPorPagarClass::detalleProveedorFacturas` (`where('empresa_id')`) y eliminar fallbacks `Empresa::first()` (`RecepcionMotoController:117`) y `session(..., 1)` (`RecepcionClass:34`); limpiar `empresa_activa_id` al revocar empresas en `HasEmpresaActiva`. | Ningún endpoint lee/escribe proveedores, almacenes ni empresas ajenas; tests cross-tenant en 403/422. | ⏳ |
| B-51 | Cerrar escalada e hijack en `UsuarioClass`: impedir reactivar usuarios inactivos de otra empresa o `SuperAdmin` inactivo; impedir a no-SuperAdmin crear/editar `Admin` o asignar permisos de `SuperAdmin`; preservar empresas de otros tenants al editar; añadir `cajas.{crear,editar,eliminar}` y `usuarios.*` a `permisos_modulos`. | Tests de aislamiento horizontal/vertical en Usuarios en verde. | ⏳ |
| B-52 | Completar eliminación de `hasAnyRole(['SuperAdmin','Admin'])`/`hasRole('Vendedor')` (~20 puntos), añadir middleware para sesión de usuario `estado = false`, proteger `/pos/imprimir*` con `ventas.ver` (y scope por `vendedor_id`), `/pos/guardar-cliente-rapido` con `clientes.crear`, y validar `maneja_motos` en rutas de motos. | Solo `SuperAdmin` usa check de rol; usuario inactivo o vendedor sin fila en `vendedores` bloqueado correctamente. | ⏳ |

### 5B. Integridad de Dinero, Cajas, CXC/CXP y Facturación
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-53 | Reemplazar las 20 lecturas de `$empresa->tasa_usd` y `$empresa->nombre_comercial` por `EmpresaMoneda` (USD) y `$empresa->nombre` en `PanelPrincipalClass`, `CuentaPorCobrarClass`, `CuentaPorPagarClass` y `ReporteClass`. | Ningún módulo usa `1.0` silencioso cuando hay tasa USD configurada. | ⏳ |
| B-54 | Cerrar fugas del cierre ciego (`CajaController::reporteX`, `imprimirReporteX`, `PanelPrincipalClass:total_en_caja_usd`), validar dueño del turno + `DB::transaction` + `lockForUpdate` en `registrarMovimiento`/`aperturarTurno`/`cerrarTurno`, filtrar `listaTurnos` para cajeros, validar `'cerrada'` en `imprimirReporteZ`, y persistir `moneda` en `cuentas_por_cobrar_abonos`. | Cajero no ve esperados ni sumandos ni movimientos/turnos ajenos; abonos Bs en método `"Efectivo"` cuadran en Bs. | ⏳ |
| B-55 | Corregir `VendedorController::catalogos:47` (`estado = 'abierta'`), filtrar `comisionesPendientes` por vendedor propio y manejar ajuste/clawback en comisiones ya liquidadas al anular/devolver. | Modal liquidar lista cajas abiertas; liquidaciones pasadas cuadran tras anulación. | ⏳ |
| B-56 | Corregir devolución + CXC (actualizar `monto_total_usd` o calcular `saldo_pendiente_usd - monto`), corregir `ProcesarDevolucionRequest` (`venta_id` + `moneda_reembolso`), evitar bypass `ventas.descuentos` vía `precioListaSinIva`, validar unicidad y `cantidad == 1` en motos/seriales del carrito POS, y no mutar `contado` a `credito` silenciosamente. | Devolución parcial en factura a crédito seguida de abono no resucita deuda; tests POS/CXC en verde. | ⏳ |
| B-57 | Ampliar `clientes.cedula` (`VARCHAR(10)` → `VARCHAR(20)`) vía migración aditiva para soportar RIFs (`J-12345678-9`) y permitir anular/devolver facturas 100% crédito/sin reembolso sin exigir turno abierto. | Registro de cliente jurídico con RIF completo sin error SQL 500. | ⏳ |

### 5C. Inventario, Recepciones y Motos
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-58 | Declarar `detalles.*.costo_unitario_bs` en `Recepcion\CrearRequest` para evitar doble escala de `usar_formula_costo_tc_menor`, enviar `aplica_iva` desde `recepcion.js`, alinear `RecepcionMotoClass` / `recepcionMoto.js` (y costo base sin IVA en recepción mixta), y corregir `Auth::id()` / `certificado_origen` en `RecepcionMotoClass`. | Recepción USD con `TC < TV` y flag activo calcula el costo exacto una sola vez. | ⏳ |
| B-59 | Alinear ENUMs de `motos.estado` y `producto_seriales.estado` en `Moto\ActualizarRequest`, `MotoController::cambiarEstado` y `Producto\*Request`; resolver edición de producto con seriales vendidos (`almacen_id` disabled). | Editar producto con seriales vendidos o cambiar estado válido de moto nunca falla 422/500. | ⏳ |
| B-60 | Proteger `RecepcionClass::anular` contra seriales ya vendidos y CXP ya abonadas; vincular `CuentaPorPagar` de `RecepcionMoto` con FK dedicada; migrar correlativos de recepción/producto/kardex/modelo a `Secuencia::siguiente`; asegurar asientos Kardex en `sincronizarSeriales` e `ImportarProductosJsonCommand`. | Anular recepción con serial vendido o CXP abonada es rechazado; 100% de cambios de stock pasan por Kardex. | ⏳ |

### 5D. Reportes y Dashboard
| ID | Tarea | Aceptación | Estado |
|---|---|---|:--:|
| B-61 | Corregir crash 500 en `ReporteController::excelCreditos` (`detalle_cxc`/`detalle_cxp`). | Exportación CSV de créditos descarga con datos reales. | ⏳ |
| B-62 | Corregir `devolucion_venta_detalles.subtotal_usd` (guardar base sin IVA), Libro de Ventas (IVA real de NC, `exento_usd`, alícuota real, sin doble resta tras anulación) y Rentabilidad. | Libro de ventas, Notas de Crédito y Rentabilidad cuadran con `ventas` y `devoluciones_venta`. | ⏳ |
| B-63 | Corregir Flujo de Caja (incluir movimientos manuales `metodo_pago_id = null`, sin doble penalización por anulaciones, filtrar CXC por `caja_id`), Ingresos (`desglose_metodos` neto de vueltos + abonos) y Devoluciones/Anulaciones (sin doble suma). | Flujo de caja cuadra exactamente con efectivo esperado de `CajaClass`. | ⏳ |
| B-64 | Corregir `reporteInventario` (incluir `stock = 0` en bajo stock y motos), `reporteStockAlmacenes:700` (`codigo_interno`/`codigosBarra`), `PanelPrincipalClass:178` (`Servicio::where(...)` en lugar de `Producto`), y `FacturaController::kpis` (`conteo_hoy` real sin cargar toda la tabla). | Dashboard, Reportes y Facturas coinciden en conteos y totales. | ⏳ |

## Fuera de alcance (no hacer)
- IGTF (D5). Clientes/métodos de pago por empresa (D4). Que el vendedor cobre (D1).

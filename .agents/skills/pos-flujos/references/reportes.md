# Reportes y definición de "venta neta"

## 1. Definiciones únicas (una sola implementación, p. ej. `VentaNetaQuery` / scope en `Venta`)
- **Venta válida**: `estado ≠ 'anulada'`.
- **Venta neta** de una factura = `total` − Σ devoluciones de esa factura (por monto).
- **Subtotal neto** (sin IVA) neto de devoluciones: base para comisiones y rentabilidad.
- **Fecha de la venta** = `fecha_emision`; **fecha de la devolución/anulación** = su propia fecha (el efecto en caja y en el período de reporte cae en la fecha del evento).
- **Flujo de caja real** = pagos de ventas + abonos CXC + ingresos − vuelto − reembolsos − egresos, por fecha de movimiento.

Todos los reportes, el dashboard y el Corte X/Z **deben** usar estas definiciones. Prohibido filtrar `estado` a mano en cada query.

## 2. Reportes y contenido esperado

| Reporte | Contenido | Permiso |
|---|---|---|
| Ventas / Ingresos | Venta neta por período, caja, cajero, método y moneda. Muestra bruto, devoluciones, anulaciones y neto. | `reportes.ver` |
| Flujo de caja | Flujo real por método (incluye abonos CXC, vuelto, reembolsos). | `reportes.ver` |
| Rentabilidad | Margen sobre venta neta; costo congelado en el renglón; opcional restar comisiones. | `reportes.financieros` |
| Créditos CXC/CXP | Saldos `pendiente + parcial` con antigüedad. El Dashboard usa **los mismos** estados. | `reportes.financieros` |
| Inventario / Stock | Valoración, mínimos, stock por almacén. | `reportes.inventario` |
| Stock por Almacenes | Stock detallado con filtros por almacén, categoría, producto y solo con stock. | `reportes.inventario` |
| Vendedores y comisiones | Venta neta, comisión ganada, pagada, pendiente por vendedor (ver `vendedores-comisiones.md`). Su total de ventas **cuadra** con Ventas/Ingresos filtrando por vendedor. | `reportes.vendedores` |
| Cuadre diario | Por caja/turno: ventas, devoluciones, anulaciones, abonos, vuelto, esperado vs contado. | `cajas.arqueo` |
| Devoluciones y anulaciones | Listado con motivo, usuario, monto, factura original. | `ventas.anular` |
| Libro de ventas | Base imponible, IVA, exento por factura. **Sin IGTF** (D5). | `reportes.financieros` |

## 3. Criterios de aceptación globales
1. Para un mismo rango, `Σ ventas netas por vendedor + ventas sin vendedor = venta neta total`.
2. El efectivo esperado de un turno = lo que muestra el flujo de caja de ese turno.
3. Dashboard (CXC, CXP, ventas del día) = reportes correspondientes.
4. Filtros por empresa siempre; clientes y métodos de pago globales (D4) no se filtran por empresa pero los documentos que los usan sí.
5. Vista previa, PDF y CSV muestran las mismas cifras.

## 4. Adopción de `VentaNetaQuery` y bugs reales en código actual
- **Adopción real de `app/Queries/VentaNetaQuery.php`:** usada en `PanelPrincipalClass`, `FacturaController::kpis`, `ReporteClass::reporteIngresos`, `ReporteVendedorController` y `ReporteController::obtenerDatosVendedores` (`desglosePorVendedor()` es código muerto). **NO** usada en `CajaClass::calcularReporteTurno`, `reporteRentabilidad`, `reporteFlujoCaja`, `reporteLibroVentas` ni `reporteDevolucionesAnulaciones`.
- **Bugs críticos detectados:**
  1. **Crash 500 en Excel de Créditos (`ReporteController.php:221,240`):** busca claves `cxc_pendientes` / `cxp_pendientes` cuando `reporteCreditos()` devuelve `detalle_cxc` / `detalle_cxp`.
  2. **`$empresa->tasa_usd` inexistente → `1.0` (`ReporteClass.php` en 9 puntos y `PanelPrincipalClass:27`):** distorsiona totales en Bs.
  3. **Rentabilidad y Libro de Ventas corrompidos (`ReporteClass.php:554-555, 1205-1249`):** restan `devolucion_venta_detalles.subtotal_usd` (CON IVA) de `venta_detalles.subtotal_usd` (SIN IVA) → IVA de devoluciones = `0.00`, `exento_usd = 0.0`, alícuota hardcodeada `'16.00%'`, y doble resta si una devolución parcial luego se anula.
  4. **Flujo de Caja (`ReporteClass.php:966-1061`):** omite movimientos manuales (`metodo_pago_id = null`) de KPIs y desglose por método, doble-penaliza ventas anuladas (excluye su pago pero resta su egreso de anulación) e ignora el filtro `caja_id` en abonos CXC.
  5. **Inventario y Stock Almacenes (`ReporteClass.php:428-475, 700`):** `reporteInventario` filtra `cantidad_actual > 0` (oculta agotados en bajo stock), calcula `total_items` antes de filtrar `bajo_stock`, ambos excluyen `motos`, y `reporteStockAlmacenes:700` lee `$prod->codigo_barra` (inexistente).
  6. **Dashboard y Facturas (`PanelPrincipalClass.php:178-181`, `FacturaController.php:38`):** Dashboard cuenta `total_servicios` desde `Producto` en vez de `Servicio` y expone `total_en_caja_usd`; `FacturaController::kpis()` da `conteo_hoy = 0`.
  7. **Ingresos (`ReporteClass.php:133, 146-195`):** `desglose_metodos` suma `VentaPago` bruto sin restar vueltos ni sumar abonos CXC, pero divide `%` entre `ventas.monto_pagado_usd`.
  8. **Devoluciones y Anulaciones (`ReporteClass.php:858-930`):** una venta con devolución parcial + posterior anulación suma dos veces en `total_general_usd`.

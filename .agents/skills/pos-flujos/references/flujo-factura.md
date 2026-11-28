# Flujo de la factura (ciclo de vida completo)

## 1. Estados

```mermaid
stateDiagram-v2
    [*] --> EnEspera: Preventa guardada (pos.acceso)
    EnEspera --> [*]: Eliminada por su dueño o admin
    EnEspera --> completada: Cajero/Admin recupera y factura (ventas.crear)
    [*] --> completada: Facturación directa (ventas.crear)
    completada --> devuelta_parcial: Devolución parcial (ventas.anular)
    devuelta_parcial --> devuelta_total: Devolución del resto
    completada --> devuelta_total: Devolución total
    completada --> anulada: Anulación (ventas.anular)
    devuelta_parcial --> anulada: Anulación del saldo restante
```

`anulada` es terminal. Una factura `devuelta_total` no se puede anular ni devolver más.

## 2. Preventa (vendedor)

- Quién: cualquier usuario con `pos.acceso` + `pos.preventa`. Un Vendedor **solo** puede crear preventas.
- La preventa guarda: cliente, ítems, precios mostrados, tipo de venta, vendedor, nota. **No** mueve stock, no crea turno ni dinero.
- Dueño = `user_id` que la crea. El vendedor ve/edita/elimina **solo las suyas**; Cajero/Admin ven todas las de la empresa.
- El `vendedor_id` de la preventa queda **fijo** al recuperarla (el cajero no lo cambia; solo Admin puede reasignarlo con motivo).
- Una preventa se consume (se elimina) dentro de la misma transacción que la factura.

## 3. Facturación (cajero / admin)

**Precondiciones**
1. Permisos `pos.acceso` + `ventas.crear`.
2. Existe un turno abierto desde el cual facturar:
   - Cajero: su propio turno abierto. Sin turno → rechazar.
   - Admin/SuperAdmin: debe **elegir una caja con turno abierto** (selector obligatorio en la barra superior). Si hay una sola, se preselecciona; si ninguna, rechazar con "No hay cajas abiertas". `caja_id`/`caja_turno_id` nunca `null`.
3. Cliente activo (global). Venta a crédito **no** permitida a "Consumidor Final" (`V-00000000`).

**Validaciones del servidor (todas obligatorias)**
- `empresaId` y `userId` del contexto autenticado, sin fallback.
- Cada ítem: pertenece a la empresa; precio de lista = el del producto/servicio/moto según `tipo_venta`.
  - Precio distinto al de lista o descuento > 0 (porcentaje o descuento especial fijo `descuento_usd` por renglón) requiere `ventas.descuentos`; el descuento tiene tope configurable (100% Admin; Cajero según config) y piso de costo (`precio_costo_usd`).
- Almacén del ítem pertenece a la empresa y está activo.
- **Stock suficiente** por almacén para productos físicos → si no alcanza, error (nunca recortar a 0).
- Moto: `disponible` bajo `lockForUpdate`; Serial: pertenece al producto, al almacén y está `disponible`.
- Método de pago existe y está activo (global). Moneda ∈ {USD, VES, COP, EUR}.
- Total y pagos recalculados en servidor.
- **Impresión por tenant (`DocumentoImpresionClass`):** factura carta (`empresa_{id}/factura` → `factura-carta` → `comercial_clasica`), ticket 80mm (`ticket-venta`) y Hoja de Garantía (`/pos/garantia/{id}` y PDF).

**Efectos (una transacción)**
1. Correlativo `VEN-` y `numero_control` generados **bajo lock** (secuencia por empresa) con índice único `(empresa_id, codigo)` y `(empresa_id, numero_control)`.
2. Cabecera + renglones + pagos.
3. Kardex `salida_venta` por producto físico; moto → `vendida`; serial → `vendido`.
4. Pago insuficiente → `condicion_pago = credito` (parcial) y se crea CXC; pago ≥ total → `contado`, vuelto = exceso.
5. **Vuelto**: se registra como salida de efectivo del turno (ver `cajas-turnos.md`).
6. **Comisión (D2)**: `comision_porcentaje` y montos se congelan al emitir sobre `subtotal_neto`.
7. IGTF: no aplica (D5).

## 4. Anulación (D3)

Quién: `pos.acceso` + `ventas.anular`. Cualquier factura `completada` o `devuelta_parcial`, **sin límite de tiempo**.

Requisitos: motivo obligatorio (≥ 5 caracteres) y un turno abierto desde el cual registrar el movimiento de dinero (mismo criterio D6 para Admin).

Efectos (una transacción, con lock sobre la venta):
1. `ventas.estado = 'anulada'`; guardar `anulada_por_id`, `anulada_at`, `motivo_anulacion`.
2. Kardex `anulacion_venta` por la **cantidad aún no devuelta** de cada producto físico, al almacén de origen.
3. Seriales → `disponible`; motos → `disponible`.
4. **CXC**: si existe, estado `anulada`, saldo 0.
5. **Dinero**: todo lo efectivamente cobrado (pagos de la venta + abonos CXC recibidos − devoluciones ya reembolsadas) se reembolsa. Se registra un movimiento `egreso` por método en el **turno abierto actual** (no se toca el turno original, que puede estar cerrado) con referencia a la factura.
6. **Comisión**: `comision_monto_* = 0`.
7. La factura sigue visible e imprimible con sello "ANULADA".

## 5. Devolución (parcial o total) (D3)

Quién: `ventas.anular`. Cualquier momento. Requiere turno abierto (D6).

- Se elige renglón y cantidad ≤ `facturado − devuelto`.
- **Monto devuelto = valor neto del renglón proporcional** (precio − descuento, con IVA, proporcional a la cantidad), **no** precio de lista × cantidad.
- Kardex `anulacion_venta` (motivo "Devolución"); seriales/motos a `disponible`.
- **Reembolso**: `tipo_reembolso ∈ {efectivo, otro_metodo(id), nota_credito/saldo_cxc, sin_reembolso}`.
  - Efectivo/otro método → movimiento `egreso` en el turno actual por ese método.
  - Si la factura tiene CXC con saldo → primero se descuenta del saldo; solo el excedente se reembolsa.
- **Comisión**: se recalcula proporcional al **monto** devuelto sobre el `subtotal_neto` (no por cantidad).
- Estado: `devuelta_parcial` o `devuelta_total` (al cubrir el 100% de cantidades).

## 6. Cuentas por cobrar (CXC)

- Se crea al facturar con saldo. Abonos: `cxc.abonar` + turno abierto (rechazar sin turno).
- Cada abono actualiza **CXC y la factura** (`monto_pagado`, `saldo_pendiente`) y entra al arqueo del turno por su método.
- Abono mayor al saldo → rechazar.
- La comisión **no** depende del cobro (D2).

## 7. Consecuencias en otros módulos (checklist por cada operación)

| Operación | Kardex | CXC | Caja/Turno | Comisión | Reportes |
|---|:--:|:--:|:--:|:--:|:--:|
| Preventa | – | – | – | – | – |
| Factura | salida | crea si hay saldo | + pagos − vuelto | congela | suma |
| Abono CXC | – | − saldo + factura | + efectivo/otro | – | flujo de caja |
| Devolución | entrada | − saldo | − reembolso | − proporcional | resta |
| Anulación | entrada | anula | − reembolso total | 0 | excluye |

## 8. Cuentas por pagar (CXP) y compras

- Se crea automáticamente al procesar una recepción (`recepciones` o `recepcion_motos`) con `condicion_pago = 'credito'`. *(Nota actual: las CXP originadas en `recepcion_motos` se crean con `recepcion_id = null`.)*
- Permiso: `cxp.ver` para consultar estados de cuenta y `cxp.abonar` para registrar pagos.
- **Abono específico (`abonarFacturaEspecifica`):** Aplica el pago a una factura de compra individual bajo `lockForUpdate()`, actualizando `monto_pagado_usd`, `saldo_pendiente_usd` y estado (`'parcial'` o `'pagada'`).
- **Abono general FIFO (`abonarGeneralDeuda`):** Distribuye un monto global entre las deudas pendientes con el proveedor, amortizando o saldando primero las facturas más antiguas (`ORDER BY fecha_emision ASC FOR UPDATE`).
- **Trazabilidad de caja:** Los abonos se asientan en `cuentas_por_pagar_abonos`. *(Comportamiento real actual: `CuentaPorPagarClass` NO exige turno abierto ni crea `CajaMovimiento`.)*

## 9. Hallazgos y bugs reales en código actual (auditoría)
1. **Bypass de `ventas.descuentos` (`VentaClass.php:710-756`, `GuardarVentaRequest.php:252-261`):** acepta `precioListaSinIva` como precio válido sin permiso y luego extrae IVA otra vez (~13.8% de descuento oculto).
2. **Doble venta de misma moto/serial (`VentaClass.php:633-660`):** no valida `$cantidad == 1` ni seriales/motos repetidos dentro del mismo carrito antes de actualizar estados.
3. **Contado mutando a crédito (`VentaClass.php:856-860`):** si `condicion_pago = 'contado'` y falta $0.01 por redondeo en Bs (o `pagos = []`), muta silenciosamente a `credito` y crea CXC.
4. **Devoluciones (`ProcesarDevolucionRequest.php:55-85`, `VentaClass.php:1331-1474`):** el FormRequest exige `venta_id` en el body aunque viene en URL y descarta `moneda_reembolso` (fuerza `'USD'` en `caja_movimientos`); `devolucion_venta_detalles.subtotal_usd` guarda monto CON IVA (opuesto a `venta_detalles`); anular/devolver exige turno abierto aun sin movimiento de dinero (`credito`/`sin_reembolso`).
5. **Deuda CXC resucitada (`VentaClass.php:1463-1474` + `CuentaPorCobrarClass.php:315,454`):** `procesarDevolucion` baja `cxc.saldo_pendiente_usd` sin bajar `monto_total_usd`, y un abono posterior recalcula `monto_total - pagado` reinyectando la deuda devuelta.
6. **Tasa fantasma (`CuentaPorCobrarClass` / `CuentaPorPagarClass`):** leen `$empresa->tasa_usd` (inexistente) y caen en `1.0`. Además `CuentaPorPagarClass:99,289` consulta `Proveedor::findOrFail` sin `empresa_id` (IDOR).
7. **Otros:** `clientes.cedula` es `VARCHAR(10)` en BD frente a `max:20` en Request (RIFs de 12 chars fallan 500); `FacturaController::kpis()` carga toda la tabla en memoria y da `conteo_hoy = 0` por comparar `Carbon` contra string; `modalAnularFactura` carece de `<form>` interno en Blade.

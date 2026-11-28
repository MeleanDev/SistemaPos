# Compras, Recepciones, Motos e Inventario

> Nota de alcance: No existen módulos ni tablas independientes de `Compra` ni `OrdenCompra`. Las compras ingresan únicamente por **Recepciones de Productos** (`recepciones`) y **Recepciones de Motos / Mixtas** (`recepcion_motos`); `orden_compra` es solo un valor del enum `tipo_documento`. El costeo es estrictamente de **último costo** (no hay promedio ponderado ni FIFO/LIFO en inventario).

## 1. Recepción de Productos (`RecepcionClass` + `recepcion.js`)
- **Permiso:** `compras.recepcion` (todas las rutas `/recepciones*`, incluida `/anular`).
- **Creación (`RecepcionClass::guardar`):** en `DB::transaction`, sin edición posterior de recepciones procesadas:
  1. Resuelve `tasaCompra`, `tasaVenta` (`tasaCambio = $tasaVenta`) y flag `Empresa::usar_formula_costo_tc_menor`.
  2. Calcula costos, descuentos por renglón, IVA, descuento global y precios detal/mayorista; registra `Recepcion` (`REC-XXXXX`, `estado = 'procesada'`) y `RecepcionDetalle`.
  3. Sobrescribe en `Producto` el **último costo** (`precio_costo_usd/bs`), precios detal/mayorista y `ultimo_margen_detal/mayorista`, y actualiza `ProductoProveedor` (`ultimo_costo_usd/bs`).
  4. Si `maneja_seriales`, crea `ProductoSerial` con `estado = 'disponible'`.
  5. Registra entrada en `KardexClass::registrarMovimiento` (`tipo_movimiento = 'entrada_recepcion'`, `documento_tipo = 'recepcion'`).
  6. Si `condicion_pago = 'credito'`, crea `CuentaPorPagar` (`estado = 'pendiente'`, `recepcion_id = $recepcion->id`).
- **Borradores:** autoguardado local (`localStorage["draft_recepcion_producto"]`, 500ms) + `recepciones_borradores`. *Deuda:* el borrador en BD se borra vía `DELETE` posterior desde `recepcion.js`, no dentro de la transacción de `guardar()`.
- **Anulación (`RecepcionClass::anular`):** marca `estado = 'anulada'`, revierte stock en Kardex (`anulacion_recepcion`, falla si no hay stock suficiente), anula `CuentaPorPagar` y ejecuta hard-delete sobre `ProductoSerial` de la recepción.

## 2. Recepción de Motos y Mixta (`RecepcionMotoClass` + `recepcionMoto.js`)
- **Permiso:** `motos.recepcion` (todas las rutas `/recepciones-motos*`, incluida `/anular`).
- **Recepción mixta:** cada renglón de `detalles[]` lleva `tipo_item: 'moto' | 'producto'`:
  - `moto`: exige `count(seriales) === cantidad`, `numero_niv`, `numero_chasis` y `numero_motor` no vacíos, únicos dentro del documento y no repetidos en `motos` de la empresa con `estado IN ('disponible', 'reservada')`. Resuelve o crea `ModeloMoto` y genera 1 fila `Moto` por serial (`estado = 'disponible'`, **sin Kardex**).
  - `producto`: actualiza precios del producto, `ProductoProveedor` y registra entrada en `Kardex` (`entrada_recepcion`, `documento_tipo = 'recepcion_moto'`).
- **Fletes y cuadre estricto:** soporta `flete_unitario` / `flete_total` e `incluir_flete_en_factura`; rechaza con 422 si `round(abs($montoBrutoUsd - $totalGlobalUsd), 2) > 0.00`.
- **Borradores:** `localStorage["draft_recepcion_moto"]` + `recepcion_motos_borradores`. `RecepcionMotoClass::guardar` SÍ borra el borrador en BD dentro de la transacción usando `borrador_id`.
- **CXP y anulación:** si es a crédito crea `CuentaPorPagar` con **`recepcion_id = null`** (por FK exclusiva a `recepciones`). `anular()` bloquea si alguna moto está `vendida`, pasa las motos del lote a `anulada`, revierte renglones `producto` en Kardex (`anulacion_recepcion`) y anula CXP por `(numero_factura, proveedor_id, empresa_id)`.

## 3. Reglas y Fórmulas Bimonetarias (`tasa_compra`, `tasa_venta`, `usar_formula_costo_tc_menor`)
Sea `tasaMenor = ($tasaCompra < $tasaVenta)`, `esVes = ($moneda === 'VES')`, y `tasaEfectivaBs = $tasaMenor ? $tasaVenta : $tasaCompra`:

| Moneda | Condición tasas | Flag `usar_formula_costo_tc_menor` | Costo Base USD / Bs | Precio Venta Con IVA USD |
|---|---|---|---|---|
| **USD** | `TC < TV` | `false` | `USD = input` · `Bs = USD * TV` | `costoTotalUsd * (1 + margen/100)` |
| **USD** | `TC < TV` | `true` *(solo SuperAdmin)* | `USD = (input * TC) / TV` · `Bs = USD * TV` | `costoTotalUsd * (1 + margen/100)` *(descuento TC/TV ya absorbido en costo)* |
| **USD** | `TC >= TV` | *(no aplica)* | `USD = input` · `Bs = USD * TC` | `(costoTotalUsd * (1 + margen/100) * TC) / TV` |
| **VES** | `TC < TV` | *(no aplica)* | `Bs = input` · `USD = Bs / TC` | `costoTotalUsd * (1 + margen/100)` |
| **VES** | `TC >= TV` | *(no aplica)* | `Bs = input` · `USD = Bs / TV` | `costoTotalUsd * (1 + margen/100)` |

- En todos los casos: `precioBs = precioUsd * tVenta`, y `precioSinIvaUsd = precioConIvaUsd / (1 + iva/100)` en PHP.
- El motor JS compartido vive en `public/estilos/jsPropios/components/calculos-compra.component.js` (`window.CalculosCompra`, documentado en `pos-architecture/references/javascript-helpers.md`).
- **Desalineaciones actuales:** `RecepcionMotoClass`/`recepcionMoto.js` y `MotoClass`/`moto.js` y `ProductoClass`/`producto.js` no usan `usar_formula_costo_tc_menor`, y `producto.js` aplica siempre `* tCompra / tVenta` sin validar `tasaMenor`.

## 4. Ciclo de Vida de Motos, Modelos, Variantes y Seriales
- **Motos (`motos.estado`):** `disponible`, `reservada`, `vendida`, `en_mantenimiento`, `anulada`. Nacen `disponible` en recepción; POS (`lockForUpdate`) pasa a `vendida`; devolución/anulación de venta vuelve a `disponible`; anulación de recepción pasa a `anulada`. (`reservada` solo vía edición manual; `MotoClass::actualizar/cambiarEstado` hoy no validan transiciones.)
- **Seriales (`producto_seriales.estado`):** `disponible`, `reservado`, `vendido`, `en_garantia`, `devuelto`. Nacen `disponible` en recepción o catálogo de producto; POS (`lockForUpdate`) pasa a `vendido` con `venta_id`/`venta_detalle_id`; devolución/anulación de venta los libera a `disponible`.
- **Variantes:** `productos` soporta `maneja_variantes` + `atributos_variantes` (JSON); en recepción y venta se registra `variante_texto`.

## 5. Kardex, Traslados, Ajustes y Sincronización de Stock
- **Punto único:** `KardexClass::registrarMovimiento` (`app/Service/Inventario/KardexClass.php`) bloquea `ProductoStockAlmacen` con `lockForUpdate()`, actualiza `cantidad_actual` (rechaza con `Exception` si hay stock insuficiente en salidas) y registra asiento inmutable en `kardex`.
- **Tipos de movimiento:**
  - **Entradas (+):** `entrada_recepcion` (`recepcion` / `recepcion_moto`), `traslado_entrada` (`movimiento_inventario`), `ajuste_positivo` (`movimiento_inventario`), `anulacion_venta` (`venta`).
  - **Salidas (-):** `salida_venta` (`venta`), `traslado_salida` (`movimiento_inventario`), `ajuste_negativo` (`movimiento_inventario`), `anulacion_recepcion` (`recepcion` / `recepcion_moto`).
- **Operaciones que hoy NO escriben en Kardex:** `ProductoClass::sincronizarSeriales` (edita `ProductoStockAlmacen` directo), `ImportarProductosJsonCommand` (sobrescribe `ProductoStockAlmacen` directo) y movimientos de `motos`.

## 6. Bugs y Brechas Reales Detectados (evidencia en código)
1. **Doble aplicación de `usar_formula_costo_tc_menor`:** `recepcion.js:1339-1345` ya escala `costoUsd = (costoInput * tCompra) / tVenta` y envía `costo_unitario_bs`, pero `Recepcion\CrearRequest.php:55-66` omite `detalles.*.costo_unitario_bs`, por lo que `RecepcionClass.php:245-251` vuelve a multiplicar por `TC/TV` una segunda vez.
2. **`recepcion.js` omite `aplica_iva` (`L1708-1732`):** si un producto está marcado exento en catálogo y el usuario le activa IVA en la recepción, `RecepcionClass.php:279-280` lo ignora y fuerza 0%.
3. **IDOR cross-tenant en `RecepcionMoto\CrearRequest` (`L16-17,37-39,65`) y `GuardarBorradorRequest` (`L17`):** `exists:` sin `where('empresa_id', $this->empresaId())`; además `RecepcionMotoController:117` hace fallback a `Empresa::first()` y `RecepcionClass:34` usa `session('empresa_activa_id', 1)`.
4. **Divergencia de costo en recepción mixta:** `RecepcionClass:507` guarda en `Producto.precio_costo_usd` el costo base sin IVA/flete; `RecepcionMotoClass:656` guarda `costo_total_unitario_usd` (CON IVA y flete), pero al anular (`L762`) revierte en Kardex con `$detalle->costo_unitario_usd` (sin IVA).
5. **Colisión de ENUMs:** `Moto\ActualizarRequest.php:69` permite `'mantenimiento'` y `'garantia'` (no existen en `motos.estado`); `Producto\CrearRequest:127`/`ActualizarRequest:126` permiten `'en_mantenimiento'` para `producto_seriales.estado` y omiten `'en_garantia'`/`'devuelto'`.
6. **Edición de productos con seriales vendidos falla 422:** `producto.js:317-325` deja `almacen_id` como `<select disabled>` en seriales vendidos, pero `Producto\ActualizarRequest:120-125` exige `seriales.*.almacen_id`.
7. **Anulación destructiva en recepciones:** `RecepcionClass::anular:631` hace hard-delete de `ProductoSerial` sin verificar si ya fueron vendidos; `RecepcionClass:627` y `RecepcionMotoClass:772` anulan CXP sin verificar abonos previos ni poner `saldo_pendiente = 0` (y en motos anula por `numero_factura + proveedor_id` por tener `recepcion_id = null`).
8. **Otros:** `RecepcionMotoClass:628` accede `$serial['certificado_origen']` sin `?? ''`; `RecepcionMotoClass:219` usa `Auth::id()` sin importar `Auth`; correlativos de recepción, producto, modelo de moto y kardex no usan `Secuencia` ni `lockForUpdate`; `RecepcionDetalle` y `ProductoSerial` reciben columnas fantasma en `RecepcionClass:474-501`.

# Brechas y backlog de rediseño de pantallas (para otra IA)

Reglas: un ítem a la vez, con `pos-architecture` (UI/JS) y el flujo correspondiente de `pos-flujos`. Cada ítem termina con: sin código huérfano (JS, rutas, modales), `@can` en botones, Pint, test específico con `--filter` (nunca `RefreshDatabase`, nunca `migrate:fresh`), estado actualizado aquí y en `mapa-pantallas.md`. Pide al usuario revisar la pantalla en el navegador.

Estados: ⏳ pendiente · 🔄 en curso · ⚠️ parcial · ✅ hecho · 🔒 bloqueado por backlog de `pos-flujos`.

## Brechas vigentes detectadas en auditoría actual

| Hallazgo en código real | Objetivo |
|---|---|
| `facturas.blade.php:243-291`: `modalAnularFactura` tiene `formId="formAnularFactura"` pero **carece de `<form id="formAnularFactura">` interno** (anular no envía nada) | Añadir `<form id="formAnularFactura">` con `@csrf` dentro del modal |
| `pos.blade.php:1825, 1891, 604, 1680`: aún conserva `modalAperturaTurnoPos`, `modalCorteXPos` (sin `@can`) y `modalReimprimirTicket` F8 (sin `@can`); `#btnCobrarPos` y Quick Cash sin `@can('ventas.crear')`; descuentos sin `@can('ventas.descuentos')` | Eliminar `modalAperturaTurnoPos`, envolver botones en `@can`, reutilizar Corte X y dejar reimpresión histórica en Facturas |
| `cxp.blade.php:263,341` + `cxp.js:341`: botones y modales de abono CXP sin `@can('cxp.abonar')` | Proteger botones/modales CXP con `@can('cxp.abonar')` igual que CXC |
| `caja.blade.php:68-73` + `caja.js:99-111, 286-315`: botones de banner y filas en Cajas no validan `cajas.arqueo`, `cajas.cerrar`, `cajas.movimientos`, `cajas.editar`/`eliminar` | Validar permisos granulares en Blade y JS |
| `configuracion.blade.php:150,167,198,297`: botones Guardar sin `@can('configuracion.editar')`; switches `maneja_motos`/`maneja_vendedores` editables sin guard SuperAdmin | Proteger con `@can('configuracion.editar')` y restringir flags de empresa a SuperAdmin |
| Navegación/enlaces: `header.blade.php:97` (`Consultor`), `reporte-vendedores.blade.php:35` (`Catálogo`), `facturas.blade.php:13` (`POS`), `moto.blade.php:133` (`Editar`), `reportes.blade.php:403` (`$manejaVendedores`) | Añadir `@can` y guards faltantes |

## Backlog

### Fase P1 — Limpieza de duplicados
| ID | Tarea | Aceptación | Estado |
|---|---|---|---|
| P-01 | Inventariar todas las acciones/botones/modales de cada pantalla `Sistema/pages/**` y su JS, y contrastar con `mapa-pantallas.md`. | Tabla completa de brechas validada por el usuario. | ✅ |
| P-02 | Quitar del POS `modalMovimientoCajaPos` y su JS; dejar atajo a Cajas. | El POS ya no registra movimientos; Cajas sí. | ✅ |
| P-03 | Quitar del POS el Cierre Z (`modalCierreZPos`); dejar solo Corte X de lectura. | Cierre Z solo en Cajas (`modalAperturaTurnoPos` queda pendiente en P-51). | ✅ |
| P-04 | Añadir `@can('cxc.abonar')` a botones de abono en CXC. | Sin permiso, no existe en el DOM. | ✅ |

### Fase P2 — Acciones sobre la factura
| ID | Tarea | Aceptación | Estado |
|---|---|---|---|
| P-10 | Facturas: acciones de fila y detalle: Reimprimir, **Anular** (modal con motivo), **Devolver** (modal de renglones), condicionadas por estado y `ventas.anular`. | Botones visibles según estado/permiso (`modalAnularFactura` sin `<form>` en P-50). | ✅ |
| P-11 | Mover buscador/flujo de devolución del POS a Facturas y eliminar rutas/JS del POS. | Rutas/UI movidas; queda método huérfano `VentaClass::buscarFacturaDevolucion()` (`L1234`) por limpiar. | ⚠️ parcial |
| P-12 | Detalle de factura: pestañas Pagos, Devoluciones/Anulación, CXC y abonos, Comisión. | Un solo lugar para ver el historial completo de la factura. | ✅ |

### Fase P3 — Vendedores y roles
| ID | Tarea | Aceptación | Estado |
|---|---|---|---|
| P-20 | POS en modo preventa para Vendedor: sin botón Cobrar, sin selector de caja, vendedor fijo. | Funciona vía JS, pero `#btnCobrarPos` y Quick Cash (`pos.blade.php:832-851`) aún existen en el DOM sin `@can('ventas.crear')`. | ⚠️ parcial |
| P-21 | POS para Admin: selector de caja obligatorio y visible (D6). | Sin caja elegida no se puede cobrar. | ✅ |
| P-22 | Vendedores: pestaña Comisiones (pendientes) y modal Liquidar. | UI implementada, pero `VendedorController::catalogos:47` devuelve `turnos_abiertos = []` por bug `'abierto'` vs `'abierta'` (B-55). | ⚠️ parcial |
| P-23 | Usuarios: rol Vendedor visible en el selector; `pos.preventa` en el modal de permisos. | Crear Vendedor desde la UI. | ✅ |
| P-24 | `maneja_vendedores` apagado oculta menú, selector del POS y pestañas. | Probado con flag apagado (falta solo tarjeta en `reportes.blade.php:403`). | ✅ |

### Fase P4 — Navegación y reportes
| ID | Tarea | Aceptación | Estado |
|---|---|---|---|
| P-30 | Reordenar el sidebar según `navegacion.md` (grupos, renombres, permisos, flags reales). | Cajero, Vendedor y Admin ven solo lo suyo. | ✅ |
| P-31 | Panel Principal: solo lectura con enlaces a la pantalla dueña; quitar acciones de negocio si existen. | Sin botones de mutación. | ✅ |
| P-32 | Centro de Reportes: ocultar tarjetas según permiso; nuevos reportes de `pos-flujos` B-32 como entradas. | Tarjetas protegidas con `@can`. | ✅ |
| P-33 | Nombres/iconos consistentes de acciones (Anular, Devolver, Abonar, Aperturar, Cerrar turno). | Revisión visual de todas las pantallas. | ✅ |

### Fase P5 — Cierre inicial
| ID | Tarea | Aceptación | Estado |
|---|---|---|---|
| P-40 | Actualizar `protocolo-refactor.md` y `mapa-pantallas.md` con lo realmente entregado. | Docs sincronizados en esta auditoría. | ✅ |
| P-41 | Recorrido por rol (SuperAdmin, Admin, Cajero, Vendedor) siguiendo `pos-flujos` de punta a punta. | Verificación técnica y auditoría completa de roles y flujos. | ✅ auditado |

### Fase P6 — Brechas Reales Detectadas en Auditoría
| ID | Tarea | Aceptación | Estado |
|---|---|---|---|
| P-50 | Añadir `<form id="formAnularFactura">` con `@csrf` dentro de `modalAnularFactura` (`facturas.blade.php:243-291`) y limpiar `VentaClass::buscarFacturaDevolucion`. | Anulación de factura desde `/facturas` envía y procesa sin error; sin código huérfano. | ⏳ |
| P-51 | Limpiar POS: eliminar `modalAperturaTurnoPos` duplicado (`pos.blade.php:1825`), envolver `#btnCobrarPos` + Quick Cash en `@can('ventas.crear')`, descuentos en `@can('ventas.descuentos')`, Corte X en `@can('cajas.arqueo')`, y reimpresión F8 en `@can('ventas.ver')`. | Un Vendedor no ve botones de cobro/descuento/apertura ni reimpresión ajena en el DOM. | ⏳ |
| P-52 | Añadir `@can` faltantes en CXP (`cxp.blade.php:263,341` + `cxp.js:341`), Cajas (`caja.blade.php:68-73` + `caja.js:99-111,286-315`), Configuración (`configuracion.blade.php:198,297` + guard `SuperAdmin` en flags) y Motos (`moto.blade.php:133`). | Ningún usuario solo-lectura ve botones de abono, cierre, arqueo o edición. | ⏳ |
| P-53 | Proteger enlaces de navegación faltantes: `header.blade.php:97` (`@can('consultor.ver')` + quitar `$.ajax` L191), `reporte-vendedores.blade.php:35` (`@can('vendedores.ver')`), `facturas.blade.php:13` (`@can('pos.acceso')`) y `reportes.blade.php:403` (`$manejaVendedores`). | Cero enlaces 403 visibles en UI. | ⏳ |
| P-54 | Corregir deuda visual/componentes: `table-dynamic.blade.php:15,17` (`style` duplicado en `<th>`), `servicio.js:92` (`bg-light`), `recepcion*-imprimir.blade.php` (`bg-light`), `configuracion.blade.php` (inputs manuales) y eliminar huérfanos (`logoSistema.blade.php`, `impresiones/ticket.blade.php`, `components/config.js`). | Cumplimiento estándar componentes y cero archivos huérfanos. | ⏳ |
| P-55 | Unificar deuda de `index()` en `UsuarioController`, `ReporteController` y `PanelPrincipalController` (cargar datos por AJAX) y migrar los 23 modales manuales restantes a `<x-modal>` (priorizando `kardex`, `cxc`, `cxp`, `caja`, `recepcion*` y `pos`). | `index()` solo devuelve vista; 100% modales con `<x-modal>`. | ⏳ |

## Fuera de alcance
Lógica de negocio (va en `pos-flujos`), rediseño visual (colores/tipografía: lo rige `ui-estandar.md`), IGTF, módulos de inventario/compras salvo lo indicado.
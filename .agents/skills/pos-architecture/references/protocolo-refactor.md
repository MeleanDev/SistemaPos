# Protocolo de refactor de módulos y tracker

## 1. Alcance
Refactorizar un módulo = su vista Blade (`Sistema/pages/...`), su JS (`public/estilos/jsPropios/...`) y, si hace falta, su controlador, requests y servicio para cumplir `backend.md`. No toques otros módulos, dependencias ni estructura de carpetas sin aprobación.

## 2. Ciclo (4 fases)
1. **Diagnóstico.** Inspecciona:
   - Blade: fondos grises, bordes en cédulas/entidades, uso de `<x-modal>`/`<x-select2>`/`<x-datatable>`/`<x-button>`, `@can` en botones, paridad headers↔columns.
   - JS: `$.ajax` directos, IDs de modal inventados, comentarios, `window.x =`, validación duplicada.
   - Backend: `empresa_id` en cada consulta, FormRequests, ausencia de validación inline, `index()` sin datos, middleware por ruta.
   Entrega un resumen breve de hallazgos.
2. **Ejecución.** Aplica `ui-estandar.md`, `componentes-blade.md`, `javascript-helpers.md` y `backend.md`.
3. **Verificación.** `vendor/bin/pint --format agent` y `php artisan test --compact --filter=Modulo` (o el archivo de test del módulo). Agrega/actualiza tests si cambió lógica o rutas.
4. **Cierre.** Actualiza el tracker de abajo con estado honesto y pide al usuario correr la suite completa.

**Confirmación:** si el usuario pidió explícitamente refactorizar el módulo, esa petición autoriza las fases 1–4; no esperes un "hazlo" extra. Pregunta antes solo si hay cambios destructivos (migraciones, borrar archivos/tests), decisiones de producto ambiguas o cambios fuera del módulo.

## 3. Checklist de cumplimiento (marca todo antes de cerrar)
- [ ] Sin `bg-light`/`alert-light`/`table-light`; contenedores `bg-white border rounded-4 shadow-xs`.
- [ ] Cédulas/RIF/sedes sin caja ni borde; switches en listas abiertas.
- [ ] Componentes `<x-*>` en vez de HTML a mano; modales con IDs generados.
- [ ] Botones de crear/mutar dentro de `@can`.
- [ ] JS sin comentarios, sin `window.x =`, sin `$.ajax` directo, usando `enviarFormulario`/`cambiarEstadoRegistro`/`consultarRegistro`/`peticionAjax`/`crearDataTable`/`crearSelect2` con sus opciones reales.
- [ ] Backend: FormRequest (array + mensajes en español), scoping por `empresa_id`, `index()` solo vista, middleware por ruta.
- [ ] Pint y tests en verde.

## 4. Tracker de módulos
Estados: ✅ cumple el checklist completo · ⚠️ funcional con desviaciones verificadas · ⏳ pendiente.

| # | Módulo | Blade (`Sistema/pages/…`) | JS (`jsPropios/…`) | Estado | Desviaciones reales verificadas |
|---|---|---|---|:---:|---|
| 1 | Empresas | `administradores/empresa.blade.php` | `empresa.js` | ⚠️ | Switches en cards con borde (`L68-124`); `lista()` sin `datatables()->of()`; rutas por `role:SuperAdmin`. |
| 2 | Almacenes | `empresa/almacen.blade.php` | `almacen.js` | ✅ | *(Nota menor: `lista()` retorna JSON plano sin `datatables()->of()`.)* |
| 3 | Configuración / Tasas | `empresa/configuracion.blade.php` | `configuracion.js` | ⚠️ | Sin `@can('configuracion.editar')` en Guardar (`L198,297`); RIF/telf manuales; `GET /datos` muta monedas. |
| 4 | Usuarios & Roles | `administradores/usuario.blade.php` | `usuario.js` | ⚠️ | `UsuarioController::index()` pasa `$catalogos`; brechas de aislamiento/permisos en `UsuarioClass`. |
| 5 | Clientes | `empresa/cliente.blade.php` | `cliente.js` | ⚠️ | `Request` no extiende `BaseRequest`; `clientes.cedula VARCHAR(10)` vs `max:20` en Request. |
| 6 | Proveedores | `empresa/proveedor.blade.php` | `proveedor.js` | ✅ | — |
| 7 | Métodos de Pago | `empresa/metodo_pago.blade.php` | `metodo_pago.js` | ✅ | *(Nota menor: rutas por `role:SuperAdmin`; `Request` no extiende `BaseRequest`.)* |
| 8 | Categorías | `empresa/categoria.blade.php` | `categoria.js` | ✅ | — |
| 9 | Servicios | `empresa/servicio.blade.php` | `servicio.js` | ⚠️ | `servicio.js:92` usa clase `bg-light` en badge "Exento". |
| 10 | Productos & Inventario | `empresa/producto.blade.php` | `producto.js` | ⚠️ | `Request` omite `empresa_id` en `proveedores.*` y choca ENUM seriales; `<select disabled>` rompe edición con seriales vendidos. |
| 11 | Recepción de Mercancía | `empresa/recepcion.blade.php` | `recepcion.js` | ⚠️ | 2 modales manuales; `bg-light` en impresión; `CrearRequest` omite `costo_unitario_bs` (doble escala); `recepcion.js` omite `aplica_iva`. |
| 12 | Kardex | `empresa/kardex.blade.php` | `kardex.js` | ⚠️ | 3 modales manuales (`modalTraslado`, `modalAjuste`, `modalConsultaStock`). |
| 13 | Motos & Seriales | `empresa/moto.blade.php` | `moto.js` | ⚠️ | `#btnEditarDesdeFicha` sin `@can('motos.editar')`; `<x-button>` en header; `ActualizarRequest` choca ENUM `motos.estado`; sin check `maneja_motos`. |
| 14 | Recepción de Motos | `empresa/recepcion-moto.blade.php` | `recepcionMoto.js` | ⚠️ | 1 modal manual; `bg-light` en impresión; `CrearRequest` omite `empresa_id` (IDOR); `Controller` usa `Empresa::first()`; sin `usar_formula_costo_tc_menor`. |
| 15 | Punto de Venta (POS) | `empresa/pos.blade.php` | `pos.js` | ⚠️ | 12 modales manuales; conserva `modalAperturaTurnoPos`/`modalCorteXPos`; botones sin `@can` (`ventas.crear`/`cajas.arqueo`/`ventas.descuentos`); `/guardar-cliente-rapido` sin `clientes.crear`. |
| 16 | Facturación / Historial | `empresa/facturas.blade.php` | `facturas.js` | ⚠️ | **Bug P-50:** `modalAnularFactura` sin `<form id="formAnularFactura">`; botón POS sin `@can('pos.acceso')`; `kpis()` da `conteo_hoy=0`. |
| 17 | Cuentas por Cobrar | `empresa/cxc.blade.php` | `cxc.js` | ⚠️ | 2 modales y tabla manuales; `L503` con `hasAnyRole`; `$empresa->tasa_usd` → `1.0`; abono resucita saldo tras devolución parcial. |
| 18 | Cuentas por Pagar | `empresa/cxp.blade.php` | `cxp.js` | ⚠️ | 2 modales y tabla manuales; sin `@can('cxp.abonar')` en fila/modales; IDOR en `detalleProveedorFacturas`; `$empresa->tasa_usd` → `1.0`. |
| 19 | Vendedores & Asesores | `empresa/vendedor.blade.php` | `vendedor.js` | ⚠️ | **Bug:** `VendedorController::catalogos` filtra `estado = 'abierto'` en vez de `'abierta'`; `comisionesPendientes` sin filtro propio. |
| 20 | Cajas & Turnos (X/Z) | `empresa/caja.blade.php` | `caja.js` | ⚠️ | `modalCorteX` manual; botones sin `@can` granular; fuga de cierre ciego en `reporteX`/`imprimirReporteX`; falta `lockForUpdate` y check dueño en movimientos. |
| 21 | Reporte Ventas por Vendedor | `empresa/reporte-vendedores.blade.php` | `reporteVendedores.js` | ⚠️ | Botón "Catálogo de Vendedores" (`L35`) sin `@can('vendedores.ver')`; bypass si usuario no tiene fila en `vendedores`. |
| 22 | Centro de Reportes | `empresa/reportes.blade.php` | `reportes.js` | ⚠️ | `index()` pasa `$catalogos`; tarjeta Vendedores sin `$manejaVendedores`; crash `excelCreditos` + bugs en Rentabilidad/Libro/Flujo/Inventario y `$empresa->tasa_usd`. |
| 23 | Consultor de Precios | `empresa/consultor-precios.blade.php` | `consultorPrecio.js` | ✅ | *(Nota menor: enlace en `header.blade.php:97` sin `@can('consultor.ver')`.)* |
| 24 | Dashboard / Panel Principal | `dashboard.blade.php` | `dashboard.js` | ⚠️ | `index()` pasa `$dashboard`; rutas sin `permission:*`; expone `total_en_caja_usd`; `total_servicios` lee `Producto`; `$empresa->tasa_usd` → `1.0`. |
| 25 | Asistente de Configuración Inicial | `Setup/configuracion_inicial.blade.php` | `setup.js` | ✅ | *(Nota menor: si ya había roles en BD no asegura rol `Vendedor`.)* |

Todos los 25 módulos cumplen el estándar JS limpio en `jsPropios/*.js` (0 `$.ajax`, 0 `window.x =`, 0 comentarios).

## 5. Roadmap de fases
Fase 1 multi-empresa y asistente ✅ · Fase 2 seguridad/roles/permisos ✅ · Fase 3 catálogos ✅ · Fase 4 compras/recepción/Kardex ✅ · Fase 5 motos ✅ · Fase 6 POS y facturación ✅ · Fase 7 créditos CXC/CXP ✅ · Fase 8 Flujos de negocio (`pos-flujos` B-00..B-43: 5 ítems parciales) ⚠️ · Fase 9 Unificación de pantallas (`pos-pantallas` P-01..P-41: 3 ítems parciales) ⚠️ · Fase 10 Hallazgos de auditoría integral (`B-50..B-64` y `P-50..P-55`) ⏳.

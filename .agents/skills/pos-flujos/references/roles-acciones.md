# Roles y matriz de acciones

## 1. Roles
| Rol | Descripción |
|---|---|
| `SuperAdmin` | Raíz global; único con bypass por rol. Gestiona empresas y métodos de pago. |
| `Admin` | Gestiona sus empresas: usuarios, catálogos, cajas, vendedores, reportes. Puede facturar eligiendo caja (D6). |
| `Operador` | Rol base; permisos asignados por usuario. Perfil típico **Cajero**: `pos.acceso, ventas.crear, cajas.ver, cajas.movimientos, cajas.arqueo, cxc.ver, cxc.abonar` (+ `ventas.descuentos`/`ventas.anular` solo si se otorga). |
| `Vendedor` | Solo preventa (D1): `pos.acceso, pos.preventa`. Asignable desde la UI. |

Reglas: SuperAdmin invisible a Admin/Operador/Vendedor. Admin solo asigna empresas que él tiene. Acciones dependen de su permiso padre (`UsuarioClass::normalizarPermisos`).

## 2. Matriz (✅ permitido · 🔑 solo con el permiso indicado · ❌ no)

| Acción | Permiso | SuperAdmin | Admin | Cajero | Vendedor |
|---|---|:--:|:--:|:--:|:--:|
| Gestionar empresas | rol SuperAdmin | ✅ | ❌ | ❌ | ❌ |
| Gestionar métodos de pago (globales) | rol SuperAdmin | ✅ | ❌ | ❌ | ❌ |
| Gestionar usuarios / permisos | `usuarios.*` | ✅ | ✅ | ❌ | ❌ |
| Catálogos (clientes, productos, almacenes…) | `modulo.*` | ✅ | ✅ | 🔑 | ❌ |
| Crear/editar vendedores y % | `vendedores.*` | ✅ | ✅ | ❌ | ❌ |
| Liquidar comisiones | `vendedores.liquidar` | ✅ | ✅ | ❌ | ❌ |
| Aperturar turno | `cajas.aperturar` | ✅ | ✅ | ❌ | ❌ |
| Crear preventa | `pos.preventa` o `ventas.crear` | ✅ | ✅ | ✅ | ✅ |
| Ver/editar/eliminar preventas | dueño o `ventas.crear` | ✅ | ✅ | ✅ (todas) | solo propias |
| Facturar | `ventas.crear` | ✅ (elige caja) | ✅ (elige caja) | ✅ (su turno) | ❌ |
| Descuento / precio distinto | `ventas.descuentos` | ✅ | ✅ | 🔑 con tope | ❌ |
| Anular / devolver | `ventas.anular` | ✅ | ✅ | 🔑 | ❌ |
| Reimprimir factura | `ventas.ver` | ✅ | ✅ | ✅ | ❌ |
| Movimientos de caja | `cajas.movimientos` | ✅ | ✅ | 🔑 su turno | ❌ |
| Corte X | `cajas.arqueo` | ✅ | ✅ | su turno | ❌ |
| Cierre Z | `cajas.cerrar` | ✅ cualquiera | ✅ cualquiera | solo el suyo, a ciegas | ❌ |
| Abonar CXC | `cxc.abonar` | ✅ | ✅ | 🔑 con turno | ❌ |
| Abonar CXP / recepciones / traslados / ajustes | permisos propios | ✅ | ✅ | 🔑 | ❌ |
| Reportes financieros | `reportes.ver` | ✅ | ✅ | ❌ | ❌ |
| Reporte de vendedores | `reportes.vendedores` | todos | todos | ❌ | solo propios |
| Consultor de precios | `consultor.ver` | ✅ | ✅ | ✅ | ✅ |
| Dashboard | `auth` (widgets filtrados por permiso en `PanelPrincipalClass`) | ✅ | ✅ | limitado | limitado |

## 3. Reglas de implementación
- Usar `@can`/middleware por permiso. Eliminar `hasRole(['SuperAdmin','Admin','superadmin','admin','administrador'])` fuera de SuperAdmin; el Admin recibe sus capacidades vía permisos del seeder.
- Los permisos "propios" (preventa propia, turno propio, vendedor propio) se imponen en servidor, no solo ocultando botones.
- `authorize()` de los FormRequest sensibles debe usar `$this->user()->can(...)` además del middleware de ruta.
- Reportes: `reportes.ver` (ventas/ingresos, flujo de caja), `reportes.financieros` (rentabilidad, créditos, libro de ventas), `reportes.inventario`, `reportes.vendedores`, `cajas.arqueo` (cuadre diario), `ventas.anular` (devoluciones/anulaciones).
- Métodos de pago y Empresas van por `role:SuperAdmin` (D4).

## 4. Hallazgos y brechas reales en código actual (auditoría)
1. **~20 llamadas residuales a `hasAnyRole(['SuperAdmin','Admin'])` / `hasRole('Vendedor')`** en `VentaClass`, `CajaClass`, `PanelPrincipalClass`, `VendedorClass`, `CuentaPorCobrarClass`, `CajaController`, `FacturaController`, `ReporteController`, `ReporteVendedorController`, 5 FormRequests y `cxc.blade.php:503`.
2. **Escalada e hijack en `UsuarioClass` (`L345-512`):** un usuario con `usuarios.crear/editar/permisos` puede secuestrar usuarios inactivos de otra empresa o `SuperAdmin` inactivos, crear/editar usuarios `Admin`, o asignar permisos de `SuperAdmin`; además al editar un usuario multi-empresa un `Admin` le desasigna las empresas ajenas.
3. **Cruce Seeder (78) vs UI `permisos_modulos` (60):** faltan `cajas.{crear,editar,eliminar}` y `usuarios.{ver,crear,editar,permisos,eliminar}` en el modal de permisos; y existen 2 permisos huérfanos sin uso (`usuarios.asignar_empresas`, `logs.ver`).
4. **Rutas POS/Impresión/Cliente rápido (`routes/admin.php:46-62`):** `/pos/imprimir*`, `/descargar-pdf*` y `/garantia*` exigen `pos.acceso` en lugar de `ventas.ver` (bloquea Facturas sin POS y permite a un Vendedor ver facturas ajenas); `/pos/guardar-cliente-rapido` no exige `clientes.crear`.
5. **Otros:** no hay middleware que valide `User.estado === true` en sesiones ya iniciadas; las rutas `/motos*`, `/modelos-motos*` y `/recepciones-motos*` no verifican `$empresa->maneja_motos`.

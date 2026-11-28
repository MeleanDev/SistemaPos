# Permisos y roles (Spatie Laravel Permission)

> **Fuente de verdad de la matriz de permisos:** `database/seeders/RolesYPermisosSeeder.php` (78 permisos, 4 roles) y `UsuarioClass` (`app/Service/Administradores/UsuarioClass.php`, clave `permisos_modulos`, 60 permisos visibles en UI). `config/permission.php` usa `teams => false`, `guard_name => 'web'`. No existe `app/Policies/`.

## 1. Roles
| Rol | Alcance |
|---|---|
| `SuperAdmin` | Raíz global: 78/78 permisos en seeder + bypass global `Gate::before` (`AppServiceProvider.php:25-27`), sin restricción de empresa (cambia con el selector del navbar). Puede crear `SuperAdmin`, `Admin`, `Operador`, `Vendedor`. |
| `Admin` | 70/78 permisos en seeder (todos excepto `empresas.*` y `metodos_pago.*`). Una o más empresas asignadas. Crea/gestiona `Admin`, `Operador` y `Vendedor` (de sus empresas). **Nunca** crea ni ve `SuperAdmin`. |
| `Operador` | 0 permisos base en el rol; se asignan directo al usuario (`model_has_permissions`). Perfil cajero típico: `pos.acceso, ventas.crear, cajas.ver, cajas.movimientos, cajas.arqueo, cxc.ver, cxc.abonar`. |
| `Vendedor` | 4 permisos en seeder (`pos.acceso, pos.preventa, reportes.vendedores, consultor.ver`). *(Nota: `UsuarioClass` al guardar sin permisos explícitos asigna los 3 primeros como directos y hereda `consultor.ver` del rol.)* No cobra ni factura ni anula; ve/elimina solo sus propias preventas y ve solo sus comisiones. |

Aislamiento:
- Los `SuperAdmin` son invisibles para `Admin`, `Operador` y `Vendedor` (tablas, selects, gestión de usuarios).
- Un `Admin` solo asigna empresas del subconjunto que él tiene.
- Un usuario no-SuperAdmin solo accede/cambia a empresas asignadas (`empresa_user`); cualquier intento externo responde 403.
- Cajeros (`/cajas/turnos/aperturar`) y usuarios vinculables a vendedores solo incluyen usuarios de la empresa activa y excluyen `SuperAdmin`.

## 2. Convención de nombres y cruce real (Seeder vs Rutas vs UI)
`{modulo}.{accion}` — **78 permisos en seeder** / **66 en `routes/admin.php`** / **60 en `UsuarioClass::permisos_modulos`**:
- **Empresas y Métodos de Pago (8):** `empresas.{ver,crear,editar,eliminar}` y `metodos_pago.{ver,crear,editar,eliminar}` — en `routes/admin.php` usan `role:SuperAdmin` (no `permission:*`); excluidos de `permisos_modulos`.
- **Catálogos y básicos:** `clientes.*`, `proveedores.*`, `categorias.*`, `servicios.*`, `almacenes.*`, `usuarios.*` (`ver`, `crear`, `editar`, `eliminar`, `permisos`, más `usuarios.asignar_empresas` **huérfano**). *(Ojo: `usuarios.ver/crear/editar/eliminar/permisos` faltan en `permisos_modulos` de la UI.)*
- **Productos & Kardex:** `productos.*`, `inventario.kardex`, `inventario.traslados`, `inventario.ajustar_stock`, `compras.recepcion`.
- **Motos & Seriales:** `motos.*` (`ver`, `crear`, `editar`, `eliminar`, `motos.recepcion`).
- **POS & Facturación:** `pos.acceso`, `pos.preventa` *(solo en Request/Service, no en ruta)*, `ventas.ver`, `ventas.crear`, `ventas.anular`, `ventas.descuentos` *(solo en Request/Service)*.
- **Cajas & Turnos:** `cajas.{ver,crear,editar,eliminar,aperturar,cerrar,movimientos,arqueo}`. *(Ojo: `cajas.crear/editar/eliminar` faltan en `permisos_modulos` de la UI.)*
- **Créditos:** `cxc.{ver,abonar}`, `cxp.{ver,abonar}`.
- **Vendedores:** `vendedores.{ver,crear,editar,eliminar,liquidar}`.
- **Reportes:** `reportes.{ver,financieros,inventario,vendedores}`.
- **Consultor & Config:** `consultor.ver`, `configuracion.{ver,editar}`, `logs.ver` **huérfano** (sin uso en rutas ni vistas).
- **Rutas solo `auth` (sin permiso de ruta):** `/panel-principal*` (filtra bloques internamente en `PanelPrincipalClass`), `/cambiar-empresa`, `/profile*` (Breeze).

## 3. Dependencia de permisos
Toda acción secundaria (`.crear`, `.editar`, `.eliminar`, `.abonar`, `.traslados`, `.ajustar_stock`, `.anular`, `.descuentos`, `.movimientos`, `.arqueo`, `.aperturar`, `.cerrar`, `.permisos`, `.recepcion`, `.preventa`, `.liquidar`) requiere su permiso padre (`.ver`, `.kardex` o `.acceso`).
- Backend: `UsuarioClass::normalizarPermisos(array $permisos)` inyecta los padres automáticamente antes de persistir.
- Frontend (`usuario.js`): activar una acción activa el switch padre; desactivar el padre desactiva todas las acciones dependientes del módulo.

## 4. Dónde se aplican y brechas de seguridad verificadas
1. **Rutas:** middleware individual por ruta (`->middleware('permission:modulo.accion')`).
2. **Blade:** botones de creación/mutación envueltos en `@can('modulo.accion')`.
3. **Sidebar:** `resources/views/Sistema/layouts/sidebar.blade.php` con `@can`/`canAny`.
4. **Nuevos permisos:** agrégalos en `RolesYPermisosSeeder` **y** en `permisos_modulos` de `UsuarioClass`, y al sidebar si hay entrada de menú.

**Brechas reales detectadas (no replicar; ver backlog B-50..B-64 en `pos-flujos`):**
- `UsuarioClass::guardar/actualizar/actualizarPermisos`: permite secuestrar usuarios inactivos cross-tenant o SuperAdmin desactivados (`L362-393`), permite a Operadores con `usuarios.crear` crear/editar `Admin` (`L345-359`) y asignar permisos exclusivos de `SuperAdmin` (`L490-512`), y al editar un usuario multi-empresa un `Admin` le desasigna otras empresas (`L451-457`).
- Aún existen ~20 llamadas a `hasAnyRole(['SuperAdmin','Admin'])` / `hasRole('Vendedor')` en Services/Controllers/Requests/Blade.
- `/pos/imprimir*`, `/pos/descargar-pdf*` y `/pos/garantia*` exigen `pos.acceso` en vez de `ventas.ver` (bloquea Facturas sin POS y expone facturas ajenas al Vendedor); `/pos/guardar-cliente-rapido` no exige `clientes.crear`.
- No existe middleware que invalide la sesión cuando `User.estado` pasa a `false`; las rutas de motos (`/motos*`, `/modelos-motos*`, `/recepciones-motos*`) no validan el flag `empresa->maneja_motos`.

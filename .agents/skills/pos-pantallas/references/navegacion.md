# Navegación (sidebar y layouts)

Fuente real: `resources/views/Sistema/layouts/sidebar.blade.php` y `header.blade.php`. Reglas generales en `SKILL.md` §2.8.

## 1. Estructura real del sidebar (implementada)

El grupo de cada sección solo se muestra si el usuario cumple al menos una condición de sus entradas. Los flags `$manejaMotos` y `$manejaVendedores` usan `?? false` sobre `empresaActiva()`.

| Grupo (`nav-small-cap`) | Entradas (`route()`, icono FA, condición real) |
|---|---|
| *(raíz)* | Panel Principal (`dashboard`, `fa-chart-pie`, todos los autenticados) |
| **Operación** | Punto de Venta (POS) (`pos`, `fa-cash-register`, `@can('pos.acceso')`) · Consultor de Precios (`consultor_precios`, `fa-barcode`, `@can('consultor.ver')`) |
| **Ventas y Caja** | Facturas (`factura`, `fa-file-invoice-dollar`, `@can('ventas.ver')`) · Cajas y Turnos (`caja`, `fa-cash-register`, `@can('cajas.ver')`) · Cuentas por Cobrar (CXC) (`cxc`, `fa-hand-holding-usd`, `@can('cxc.ver')`) |
| **Equipo de Ventas** *(si `$manejaVendedores`)* | Vendedores y Comisiones (`vendedor`, `fa-user-tie`, `@can('vendedores.ver')`) |
| **Compras** | Recepción Mercancía (`recepcion`, `fa-truck-loading`, `@can('compras.recepcion')`) · Recepción de Motos (`recepcion_moto`, `fa-truck-ramp-box`, `$manejaMotos && @can('motos.recepcion')`) · Proveedores (`proveedor`, `fa-truck-moving`, `@can('proveedores.ver')`) · Cuentas por Pagar (CXP) (`cxp`, `fa-file-invoice`, `@can('cxp.ver')`) |
| **Inventario y Catálogo** *(submenú colapsable `has-arrow`, `fa-boxes-stacked`)* | Categorías (`categoria`, `fa-tags`, `@can('categorias.ver')`) · Productos (`producto`, `fa-boxes-stacked`, `@can('productos.ver')`) · Motos & Seriales (`moto`, `fa-motorcycle`, `$manejaMotos && @can('motos.ver')`) · Servicios (`servicio`, `fa-wrench`, `@can('servicios.ver')`) · Almacenes (`almacen`, `fa-warehouse`, `@can('almacenes.ver')`) · Movimiento Kardex (`kardex`, `fa-dolly`, `@can('inventario.kardex')`) |
| **Clientes** | Clientes (`cliente`, `fa-users`, `@can('clientes.ver')`) |
| **Informes** | Centro de Reportes (`reportes`, `fa-chart-pie`, `canAny(['reportes.ver','reportes.financieros','reportes.inventario','cajas.arqueo','ventas.anular'])`) · Ventas por Vendedor (`reportes.vendedores`, `fa-user-tie`, `$manejaVendedores && @can('reportes.vendedores')`) |
| **Sistema** | Empresas / Sedes (`empresa`, `fa-building`, `@hasrole('SuperAdmin')`) · Métodos de Pago (`metodo_pago`, `fa-credit-card`, `@hasrole('SuperAdmin')`) · Usuarios & Roles (`usuario`, `fa-users-cog`, `@can('usuarios.ver')`) · Configuración (`configuracion`, `fa-sliders-h`, `@can('configuracion.ver')`) |
| *(pie)* | Cerrar Sesión (`POST logout`, `fa-power-off`, todos) |

## 2. Brechas reales pendientes en navegación y enlaces
1. **`header.blade.php:97-106`:** el botón `Consultor` en la barra superior NO está envuelto en `@can('consultor.ver')` (cualquier rol ve el enlace y al hacer clic recibe 403). Además `header.blade.php:191` usa `$.ajax` directo al cambiar empresa.
2. **`reporte-vendedores.blade.php:35-39`:** el botón "Catálogo de Vendedores" (`route('vendedor')`) NO tiene `@can('vendedores.ver')`.
3. **`facturas.blade.php:13`:** el botón "Ir al Punto de Venta (POS)" NO tiene `@can('pos.acceso')`.
4. **`reportes.blade.php:403`:** la tarjeta "Vendedores & Comisiones" en Centro de Reportes verifica `@can('reportes.vendedores')` pero omite comprobar `$manejaVendedores`.

## 3. Layouts
- `app.blade.php`: pantallas de administración (incluye `header`, `sidebar`, `footer`, `js-components`, PWA).
- `pos-layout.blade.php`: POS (sin sidebar; barra superior con turno/caja/tasa/preventas).
- `consultor-layout.blade.php`: modo kiosco, sin navegación.

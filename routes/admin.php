<?php

use App\Http\Controllers\Administradores\EmpresaController;
use App\Http\Controllers\Administradores\UsuarioController;
use App\Http\Controllers\Empresa\AlmacenController;
use App\Http\Controllers\Empresa\CajaController;
use App\Http\Controllers\Empresa\CategoriaController;
use App\Http\Controllers\Empresa\ClienteController;
use App\Http\Controllers\Empresa\ConfiguracionController;
use App\Http\Controllers\Empresa\ConsultorPrecioController;
use App\Http\Controllers\Empresa\CuentaPorCobrarController;
use App\Http\Controllers\Empresa\CuentaPorPagarController;
use App\Http\Controllers\Empresa\FacturaController;
use App\Http\Controllers\Empresa\KardexController;
use App\Http\Controllers\Empresa\MetodoPagoController;
use App\Http\Controllers\Empresa\ModeloMotoController;
use App\Http\Controllers\Empresa\MotoController;
use App\Http\Controllers\Empresa\PosController;
use App\Http\Controllers\Empresa\ProductoController;
use App\Http\Controllers\Empresa\ProveedorController;
use App\Http\Controllers\Empresa\RecepcionController;
use App\Http\Controllers\Empresa\RecepcionMotoController;
use App\Http\Controllers\Empresa\ReporteController;
use App\Http\Controllers\Empresa\ReporteVendedorController;
use App\Http\Controllers\Empresa\ServicioController;
use App\Http\Controllers\Empresa\VendedorController;
use App\Http\Controllers\PanelPrincipalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::controller(PanelPrincipalController::class)->group(function () {
        Route::get('/panel-principal', 'index')->name('dashboard');
        Route::get('/panel-principal/datos', 'datos')->name('dashboard.datos');
    });

    Route::post('/cambiar-empresa', [UsuarioController::class, 'cambiarEmpresa'])->name('cambiar_empresa');

    Route::middleware('permission:consultor.ver')->controller(ConsultorPrecioController::class)->group(function () {
        Route::get('/consultor-precios', 'index')->name('consultor_precios');
        Route::get('/consultor-precios/datos', 'datos');
        Route::get('/consultor-precios/buscar', 'buscar');
    });

    Route::middleware('permission:pos.acceso')->controller(PosController::class)->group(function () {
        Route::get('/pos', 'index')->name('pos');
        Route::get('/pos/datos', 'datos');
        Route::get('/pos/buscar-productos', 'buscarProductos');
        Route::get('/pos/buscar-clientes', 'buscarClientes');
        Route::post('/pos/guardar-cliente-rapido', 'guardarClienteRapido');
        Route::post('/pos/guardar', 'guardar')->middleware('permission:ventas.crear');
        Route::post('/pos/en-espera/guardar', 'guardarEnEspera');
        Route::get('/pos/en-espera/lista', 'listarEnEspera');
        Route::get('/pos/en-espera/{id}/recuperar', 'recuperarEnEspera');
        Route::delete('/pos/en-espera/{id}', 'eliminarEnEspera');
        Route::get('/pos/imprimir/{id}', 'imprimir')->name('pos.imprimir');
        Route::get('/pos/imprimir-carta/{id}', 'imprimirCarta')->name('pos.imprimir_carta');
        Route::get('/pos/imprimir-ticket/{id}', 'imprimirTicket')->name('pos.imprimir_ticket');
        Route::get('/pos/garantia/{id}', 'imprimirGarantia')->name('pos.imprimir_garantia');
        Route::get('/pos/descargar-pdf/{id}', 'descargarPdf')->name('pos.descargar_pdf');
        Route::get('/pos/garantia-pdf/{id}', 'descargarGarantiaPdf')->name('pos.descargar_garantia_pdf');
    });

    Route::controller(FacturaController::class)->group(function () {
        Route::get('/facturas', 'index')->name('factura')->middleware('permission:ventas.ver');
        Route::get('/facturas/kpis', 'kpis')->middleware('permission:ventas.ver');
        Route::get('/facturas/lista', 'lista')->middleware('permission:ventas.ver');
        Route::get('/facturas/{id}', 'detalle')->middleware('permission:ventas.ver');
        Route::get('/facturas/{id}/devolucion-datos', 'devolucionDatos')->middleware('permission:ventas.anular');
        Route::post('/facturas/{id}/devolver', 'devolver')->middleware('permission:ventas.anular');
        Route::post('/facturas/{id}/anular', 'anular')->middleware('permission:ventas.anular');
    });

    Route::controller(ConfiguracionController::class)->group(function () {
        Route::get('/configuracion', 'index')->name('configuracion')->middleware('permission:configuracion.ver');
        Route::get('/configuracion/datos', 'datos')->middleware('permission:configuracion.ver');
        Route::post('/configuracion/empresa', 'actualizarEmpresa')->middleware('permission:configuracion.editar');
        Route::post('/configuracion/monedas', 'actualizarMonedas')->middleware('permission:configuracion.editar');
    });

    Route::controller(ProductoController::class)->group(function () {
        Route::get('/productos', 'index')->name('producto')->middleware('permission:productos.ver');
        Route::get('/productos/lista', 'lista')->middleware('permission:productos.ver');
        Route::get('/productos/catalogos', 'catalogos')->middleware('permission:productos.ver');
        Route::get('/productos/{id}', 'detalle')->middleware('permission:productos.ver');
        Route::post('/productos', 'guardar')->middleware('permission:productos.crear');
        Route::put('/productos/actualizar/{id}', 'actualizar')->middleware('permission:productos.editar');
        Route::delete('/productos/{id}', 'eliminar')->middleware('permission:productos.eliminar');
    });

    Route::controller(MotoController::class)->group(function () {
        Route::get('/motos', 'index')->name('moto')->middleware('permission:motos.ver');
        Route::get('/motos/lista', 'lista')->middleware('permission:motos.ver');
        Route::get('/motos/catalogos', 'catalogos')->middleware('permission:motos.ver');
        Route::get('/motos/{id}', 'detalle')->middleware('permission:motos.ver');
        Route::put('/motos/actualizar/{id}', 'actualizar')->middleware('permission:motos.editar');
        Route::post('/motos/{id}/cambiar-estado', 'cambiarEstado')->middleware('permission:motos.eliminar');
    });

    Route::controller(ModeloMotoController::class)->group(function () {
        Route::get('/modelos-motos/lista', 'lista')->middleware('permission:motos.ver');
        Route::get('/modelos-motos/catalogos', 'catalogos')->middleware('permission:motos.ver');
        Route::get('/modelos-motos/proxima-referencia', 'proximaReferencia')->middleware('permission:motos.ver');
        Route::get('/modelos-motos/{id}', 'detalle')->middleware('permission:motos.ver');
        Route::post('/modelos-motos', 'guardar')->middleware('permission:motos.crear');
        Route::put('/modelos-motos/actualizar/{id}', 'actualizar')->middleware('permission:motos.editar');
        Route::delete('/modelos-motos/{id}', 'eliminar')->middleware('permission:motos.eliminar');
    });

    Route::controller(RecepcionController::class)->group(function () {
        Route::get('/recepciones', 'index')->middleware('permission:compras.recepcion')->name('recepcion');
        Route::get('/recepciones/lista', 'lista')->middleware('permission:compras.recepcion');
        Route::get('/recepciones/catalogos', 'catalogos')->middleware('permission:compras.recepcion');
        Route::get('/recepciones/borradores', 'listarBorradores')->middleware('permission:compras.recepcion');
        Route::get('/recepciones/borradores/{id}', 'recuperarBorrador')->middleware('permission:compras.recepcion');
        Route::post('/recepciones/borradores', 'guardarBorrador')->middleware('permission:compras.recepcion');
        Route::delete('/recepciones/borradores/{id}', 'eliminarBorrador')->middleware('permission:compras.recepcion');
        Route::get('/recepciones/{id}', 'detalle')->middleware('permission:compras.recepcion');
        Route::get('/recepciones/{id}/imprimir', 'imprimir')->middleware('permission:compras.recepcion')->name('recepcion.imprimir');
        Route::post('/recepciones', 'guardar')->middleware('permission:compras.recepcion');
        Route::post('/recepciones/{id}/anular', 'anular')->middleware('permission:compras.recepcion');
    });

    Route::middleware('permission:motos.recepcion')->controller(RecepcionMotoController::class)->group(function () {
        Route::get('/recepciones-motos', 'index')->name('recepcion_moto');
        Route::get('/recepciones-motos/lista', 'lista');
        Route::get('/recepciones-motos/catalogos', 'catalogos');
        Route::get('/recepciones-motos/borradores', 'listarBorradores');
        Route::get('/recepciones-motos/borradores/{id}', 'recuperarBorrador');
        Route::post('/recepciones-motos/borradores', 'guardarBorrador');
        Route::delete('/recepciones-motos/borradores/{id}', 'eliminarBorrador');
        Route::get('/recepciones-motos/{id}', 'detalle');
        Route::get('/recepciones-motos/{id}/imprimir', 'imprimir')->name('recepcion_moto.imprimir');
        Route::post('/recepciones-motos', 'guardar');
        Route::post('/recepciones-motos/{id}/anular', 'anular');
    });

    Route::controller(ServicioController::class)->group(function () {
        Route::get('/servicios', 'index')->name('servicio')->middleware('permission:servicios.ver');
        Route::get('/servicios/lista', 'lista')->middleware('permission:servicios.ver');
        Route::get('/servicios/catalogos', 'catalogos')->middleware('permission:servicios.ver');
        Route::get('/servicios/{id}', 'detalle')->middleware('permission:servicios.ver');
        Route::post('/servicios', 'guardar')->middleware('permission:servicios.crear');
        Route::put('/servicios/actualizar/{id}', 'actualizar')->middleware('permission:servicios.editar');
        Route::delete('/servicios/{id}', 'eliminar')->middleware('permission:servicios.eliminar');
    });

    Route::controller(CategoriaController::class)->group(function () {
        Route::get('/categorias', 'index')->name('categoria')->middleware('permission:categorias.ver');
        Route::get('/categorias/lista', 'lista')->middleware('permission:categorias.ver');
        Route::get('/categorias/{id}', 'detalle')->middleware('permission:categorias.ver');
        Route::post('/categorias', 'guardar')->middleware('permission:categorias.crear');
        Route::put('/categorias/actualizar/{id}', 'actualizar')->middleware('permission:categorias.editar');
        Route::delete('/categorias/{id}', 'eliminar')->middleware('permission:categorias.eliminar');
    });

    Route::controller(AlmacenController::class)->group(function () {
        Route::get('/almacenes', 'index')->name('almacen')->middleware('permission:almacenes.ver');
        Route::get('/almacenes/lista', 'lista')->middleware('permission:almacenes.ver');
        Route::get('/almacenes/{id}', 'detalle')->middleware('permission:almacenes.ver');
        Route::post('/almacenes', 'guardar')->middleware('permission:almacenes.crear');
        Route::put('/almacenes/actualizar/{id}', 'actualizar')->middleware('permission:almacenes.editar');
        Route::delete('/almacenes/{id}', 'eliminar')->middleware('permission:almacenes.eliminar');
    });

    Route::controller(KardexController::class)->group(function () {
        Route::get('/kardex', 'index')->name('kardex')->middleware('permission:inventario.kardex');
        Route::get('/kardex/lista', 'lista')->middleware('permission:inventario.kardex');
        Route::get('/kardex/kpis', 'kpis')->middleware('permission:inventario.kardex');
        Route::get('/kardex/catalogos', 'catalogos')->middleware('permission:inventario.kardex');
        Route::get('/kardex/stock-producto/{productoId}', 'stockProducto')->middleware('permission:inventario.kardex');
        Route::post('/kardex/ajuste', 'ajustar')->middleware('permission:inventario.ajustar_stock');
        Route::post('/kardex/traslado', 'trasladar')->middleware('permission:inventario.traslados');
        Route::get('/kardex/comprobante/{id}', 'comprobante')->name('kardex.comprobante')->middleware('permission:inventario.kardex');
    });

    Route::controller(UsuarioController::class)->group(function () {
        Route::get('/usuarios', 'index')->name('usuario')->middleware('permission:usuarios.ver');
        Route::get('/usuarios/lista', 'lista')->middleware('permission:usuarios.ver');
        Route::get('/usuarios/catalogos', 'catalogos')->middleware('permission:usuarios.ver');
        Route::get('/usuarios/{id}', 'detalle')->middleware('permission:usuarios.ver');
        Route::post('/usuarios', 'guardar')->middleware('permission:usuarios.crear');
        Route::put('/usuarios/actualizar/{id}', 'actualizar')->middleware('permission:usuarios.editar');
        Route::post('/usuarios/{id}/permisos', 'actualizarPermisos')->middleware('permission:usuarios.permisos');
        Route::delete('/usuarios/{id}', 'eliminar')->middleware('permission:usuarios.eliminar');
    });

    Route::middleware('role:SuperAdmin')->controller(EmpresaController::class)->group(function () {
        Route::get('/empresas', 'index')->name('empresa');
        Route::get('/empresas/lista', 'lista');
        Route::get('/empresas/{id}', 'detalle');
        Route::post('/empresas', 'guardar');
        Route::put('/empresas/actualizar/{id}', 'actualizar');
        Route::delete('/empresas/{id}', 'eliminar');
    });

    Route::controller(ClienteController::class)->group(function () {
        Route::get('/clientes', 'index')->name('cliente')->middleware('permission:clientes.ver');
        Route::get('/clientes/lista', 'lista')->middleware('permission:clientes.ver');
        Route::get('/clientes/{id}', 'detalle')->middleware('permission:clientes.ver');
        Route::post('/clientes', 'guardar')->middleware('permission:clientes.crear');
        Route::put('/clientes/actualizar/{id}', 'actualizar')->middleware('permission:clientes.editar');
        Route::delete('/clientes/{id}', 'eliminar')->middleware('permission:clientes.eliminar');
    });

    Route::controller(ProveedorController::class)->group(function () {
        Route::get('/proveedores', 'index')->name('proveedor')->middleware('permission:proveedores.ver');
        Route::get('/proveedores/lista', 'lista')->middleware('permission:proveedores.ver');
        Route::get('/proveedores/{id}', 'detalle')->middleware('permission:proveedores.ver');
        Route::post('/proveedores', 'guardar')->middleware('permission:proveedores.crear');
        Route::put('/proveedores/actualizar/{id}', 'actualizar')->middleware('permission:proveedores.editar');
        Route::delete('/proveedores/{id}', 'eliminar')->middleware('permission:proveedores.eliminar');
    });

    Route::controller(CuentaPorCobrarController::class)->group(function () {
        Route::get('/cuentas-por-cobrar', 'index')->name('cxc')->middleware('permission:cxc.ver');
        Route::get('/cuentas-por-cobrar/lista', 'lista')->middleware('permission:cxc.ver');
        Route::get('/cuentas-por-cobrar/catalogos', 'catalogos')->middleware('permission:cxc.ver');
        Route::get('/cuentas-por-cobrar/cliente/{id}', 'clienteDetalle')->middleware('permission:cxc.ver');
        Route::post('/cuentas-por-cobrar/abonar-factura', 'abonarFactura')->middleware('permission:cxc.abonar');
        Route::post('/cuentas-por-cobrar/abonar-general', 'abonarGeneral')->middleware('permission:cxc.abonar');
        Route::get('/cuentas-por-cobrar/ticket/{id}', 'imprimirTicket')->name('cxc.ticket')->middleware('permission:cxc.ver');
    });

    Route::controller(CuentaPorPagarController::class)->group(function () {
        Route::get('/cuentas-por-pagar', 'index')->name('cxp')->middleware('permission:cxp.ver');
        Route::get('/cuentas-por-pagar/lista', 'lista')->middleware('permission:cxp.ver');
        Route::get('/cuentas-por-pagar/catalogos', 'catalogos')->middleware('permission:cxp.ver');
        Route::get('/cuentas-por-pagar/proveedor/{id}', 'proveedorDetalle')->middleware('permission:cxp.ver');
        Route::post('/cuentas-por-pagar/abonar-factura', 'abonarFactura')->middleware('permission:cxp.abonar');
        Route::post('/cuentas-por-pagar/abonar-general', 'abonarGeneral')->middleware('permission:cxp.abonar');
        Route::get('/cuentas-por-pagar/ticket/{id}', 'imprimirTicket')->name('cxp.ticket')->middleware('permission:cxp.ver');
    });

    Route::middleware('role:SuperAdmin')->controller(MetodoPagoController::class)->group(function () {
        Route::get('/metodos-pago', 'index')->name('metodo_pago');
        Route::get('/metodos-pago/lista', 'lista');
        Route::get('/metodos-pago/{id}', 'detalle');
        Route::post('/metodos-pago', 'guardar');
        Route::put('/metodos-pago/actualizar/{id}', 'actualizar');
        Route::delete('/metodos-pago/{id}', 'eliminar');
    });

    Route::controller(VendedorController::class)->group(function () {
        Route::get('/vendedores', 'index')->name('vendedor')->middleware('permission:vendedores.ver');
        Route::get('/vendedores/lista', 'lista')->middleware('permission:vendedores.ver');
        Route::get('/vendedores/catalogos', 'catalogos')->middleware('permission:vendedores.ver');
        Route::get('/vendedores/activos', 'activos')->middleware('permission:vendedores.ver');
        Route::get('/vendedores/{id}/comisiones-pendientes', 'comisionesPendientes')->middleware('permission:vendedores.ver');
        Route::post('/vendedores/{id}/liquidar', 'liquidarComisiones')->middleware('permission:vendedores.liquidar');
        Route::get('/vendedores/{id}', 'detalle')->middleware('permission:vendedores.ver');
        Route::post('/vendedores', 'guardar')->middleware('permission:vendedores.crear');
        Route::put('/vendedores/actualizar/{id}', 'actualizar')->middleware('permission:vendedores.editar');
        Route::delete('/vendedores/{id}', 'eliminar')->middleware('permission:vendedores.eliminar');
    });

    Route::controller(CajaController::class)->group(function () {
        Route::get('/cajas', 'index')->name('caja')->middleware('permission:cajas.ver');
        Route::get('/cajas/catalogos', 'catalogos')->middleware('permission:cajas.ver');
        Route::get('/cajas/lista', 'lista')->middleware('permission:cajas.ver');
        Route::get('/cajas/turnos/lista', 'listaTurnos')->middleware('permission:cajas.ver');
        Route::get('/cajas/disponibles', 'cajasDisponibles')->middleware('permission:cajas.ver');
        Route::get('/cajas/cajeros-disponibles', 'cajerosDisponibles')->middleware('permission:cajas.ver');
        Route::get('/cajas/turno-activo', 'turnoActivo')->middleware('permission:cajas.ver');
        Route::get('/cajas/turnos/{id}/reporte-x', 'reporteX')->middleware('permission:cajas.arqueo');
        Route::get('/cajas/turnos/{id}/imprimir-x', 'imprimirReporteX')->name('cajas.imprimir_x')->middleware('permission:cajas.arqueo');
        Route::get('/cajas/turnos/{id}/imprimir-z', 'imprimirReporteZ')->name('cajas.imprimir_z')->middleware('permission:cajas.arqueo');
        Route::get('/cajas/{id}', 'detalle')->middleware('permission:cajas.ver');
        Route::post('/cajas', 'guardar')->middleware('permission:cajas.crear');
        Route::put('/cajas/actualizar/{id}', 'actualizar')->middleware('permission:cajas.editar');
        Route::delete('/cajas/{id}', 'eliminar')->middleware('permission:cajas.eliminar');
        Route::post('/cajas/turnos/aperturar', 'aperturarTurno')->middleware('permission:cajas.aperturar');
        Route::match(['post', 'put'], '/cajas/turnos/{id}/cerrar', 'cerrarTurno')->middleware('permission:cajas.cerrar');
        Route::post('/cajas/movimientos', 'registrarMovimiento')->middleware('permission:cajas.movimientos');
    });

    Route::controller(ReporteController::class)->group(function () {
        Route::get('/reportes', 'index')->name('reportes')
            ->middleware('permission:reportes.ver|reportes.financieros|reportes.inventario|reportes.vendedores|cajas.arqueo|ventas.anular');

        // Ingresos y Flujo de Caja (reportes.ver)
        Route::middleware('permission:reportes.ver')->group(function () {
            Route::get('/reportes/ingresos', 'ingresos');
            Route::get('/reportes/ingresos/pdf', 'pdfIngresos')->name('reportes.ingresos.pdf');
            Route::get('/reportes/ingresos/excel', 'excelIngresos')->name('reportes.ingresos.excel');

            Route::get('/reportes/flujo-caja', 'flujoCaja');
            Route::get('/reportes/flujo-caja/pdf', 'pdfFlujoCaja')->name('reportes.flujo_caja.pdf');
            Route::get('/reportes/flujo-caja/excel', 'excelFlujoCaja')->name('reportes.flujo_caja.excel');
        });

        // Financieros: Créditos, Rentabilidad, Libro de Ventas (reportes.financieros)
        Route::middleware('permission:reportes.financieros')->group(function () {
            Route::get('/reportes/creditos', 'creditos');
            Route::get('/reportes/creditos/pdf', 'pdfCreditos')->name('reportes.creditos.pdf');
            Route::get('/reportes/creditos/excel', 'excelCreditos')->name('reportes.creditos.excel');

            Route::get('/reportes/rentabilidad', 'rentabilidad');
            Route::get('/reportes/rentabilidad/pdf', 'pdfRentabilidad')->name('reportes.rentabilidad.pdf');
            Route::get('/reportes/rentabilidad/excel', 'excelRentabilidad')->name('reportes.rentabilidad.excel');

            Route::get('/reportes/libro-ventas', 'libroVentas');
            Route::get('/reportes/libro-ventas/pdf', 'pdfLibroVentas')->name('reportes.libro_ventas.pdf');
            Route::get('/reportes/libro-ventas/excel', 'excelLibroVentas')->name('reportes.libro_ventas.excel');
        });

        // Inventario y Stock Almacenes (reportes.inventario)
        Route::middleware('permission:reportes.inventario')->group(function () {
            Route::get('/reportes/inventario', 'inventario');
            Route::get('/reportes/inventario/pdf', 'pdfInventario')->name('reportes.inventario.pdf');
            Route::get('/reportes/inventario/excel', 'excelInventario')->name('reportes.inventario.excel');

            Route::get('/reportes/stock-almacenes', 'stockAlmacenes')->name('reportes.stock_almacenes');
            Route::get('/reportes/stock-almacenes/pdf', 'pdfStockAlmacenes')->name('reportes.stock_almacenes.pdf');
            Route::get('/reportes/stock-almacenes/excel', 'excelStockAlmacenes')->name('reportes.stock_almacenes.excel');
        });

        // Operativos: Cuadre Diario (cajas.arqueo)
        Route::middleware('permission:cajas.arqueo')->group(function () {
            Route::get('/reportes/cuadre-diario', 'cuadreDiario');
            Route::get('/reportes/cuadre-diario/pdf', 'pdfCuadreDiario')->name('reportes.cuadre_diario.pdf');
            Route::get('/reportes/cuadre-diario/excel', 'excelCuadreDiario')->name('reportes.cuadre_diario.excel');
        });

        // Auditoría / Seguridad: Devoluciones y Anulaciones (ventas.anular)
        Route::middleware('permission:ventas.anular')->group(function () {
            Route::get('/reportes/devoluciones-anulaciones', 'devolucionesAnulaciones');
            Route::get('/reportes/devoluciones-anulaciones/pdf', 'pdfDevolucionesAnulaciones')->name('reportes.devoluciones_anulaciones.pdf');
            Route::get('/reportes/devoluciones-anulaciones/excel', 'excelDevolucionesAnulaciones')->name('reportes.devoluciones_anulaciones.excel');
        });
    });

    Route::prefix('reportes/vendedores')->group(function () {
        Route::get('/', [ReporteVendedorController::class, 'index'])->name('reportes.vendedores')->middleware('permission:reportes.vendedores');
        Route::get('/catalogos', [ReporteVendedorController::class, 'catalogos'])->middleware('permission:reportes.vendedores');
        Route::get('/kpis', [ReporteVendedorController::class, 'kpis'])->middleware('permission:reportes.vendedores');
        Route::get('/lista', [ReporteVendedorController::class, 'lista'])->middleware('permission:reportes.vendedores');
        Route::get('/resumen', [ReporteVendedorController::class, 'resumenVendedores'])->middleware('permission:reportes.vendedores');
        Route::get('/json', [ReporteController::class, 'vendedores'])->name('reportes.vendedores.json')->middleware('permission:reportes.vendedores|reportes.ver');
        Route::get('/pdf', [ReporteController::class, 'pdfVendedores'])->name('reportes.vendedores.pdf')->middleware('permission:reportes.vendedores|reportes.ver');
        Route::get('/excel', [ReporteController::class, 'excelVendedores'])->name('reportes.vendedores.excel')->middleware('permission:reportes.vendedores|reportes.ver');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

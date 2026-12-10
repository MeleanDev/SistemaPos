<?php

use App\Models\Almacen;
use App\Models\Caja;
use App\Models\CajaTurno;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\EmpresaMoneda;
use App\Models\MetodoPago;
use App\Models\Producto;
use App\Models\ProductoCodigoBarra;
use App\Models\ProductoStockAlmacen;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $this->empresa = Empresa::create([
        'rif' => 'J-776655443',
        'nombre' => 'Empresa POS Veloz Test',
        'razon_social' => 'Empresa POS Veloz Test C.A.',
        'direccion' => 'Av. POS 100',
        'estado' => true,
    ]);

    EmpresaMoneda::create([
        'empresa_id' => $this->empresa->id,
        'codigo' => 'USD',
        'nombre' => 'Dólar',
        'simbolo' => '$',
        'tasa_cambio' => 100.0000,
        'es_principal' => false,
        'estado' => true,
    ]);

    $this->user = User::create([
        'name' => 'V-77665544',
        'nombre' => 'Cajero',
        'apellido' => 'POS',
        'email' => 'cajero.pos.veloz@test.com',
        'password' => bcrypt('password123'),
        'estado' => true,
    ]);
    $this->user->empresas()->attach($this->empresa->id, ['es_predeterminada' => true, 'estado' => true]);

    foreach (['pos.acceso', 'ventas.crear'] as $permName) {
        $perm = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        $this->user->givePermissionTo($perm);
    }

    $this->almacen = Almacen::create([
        'empresa_id' => $this->empresa->id,
        'codigo' => 'ALM-POS',
        'nombre' => 'PISO DE VENTA',
        'estado' => true,
    ]);

    $this->categoria = Categoria::create([
        'empresa_id' => $this->empresa->id,
        'codigo' => 'CAT-POS',
        'nombre' => 'Electrodomésticos',
        'estado' => true,
    ]);

    $this->cliente = Cliente::firstOrCreate(
        ['cedula' => 'V-00000000'],
        [
            'nombre' => 'Consumidor',
            'apellido' => 'Final',
            'telefono' => '0000-0000000',
            'correo' => 'cliente@pos.com',
            'direccion' => 'Ciudad',
            'tipo_cliente' => 'detal',
            'estado' => true,
        ]
    );

    $this->metodoPago = MetodoPago::firstOrCreate(
        ['nombre' => 'Efectivo USD Test'],
        [
            'descripcion' => 'Efectivo en divisas',
            'es_efectivo' => true,
            'estado' => true,
        ]
    );

    $this->caja = Caja::create([
        'empresa_id' => $this->empresa->id,
        'codigo' => 'CAJA-01',
        'nombre' => 'Caja Principal',
        'estado' => true,
    ]);

    $this->turno = CajaTurno::create([
        'empresa_id' => $this->empresa->id,
        'caja_id' => $this->caja->id,
        'user_id' => $this->user->id,
        'aperturado_por' => $this->user->id,
        'monto_apertura_usd' => 100.00,
        'monto_apertura_bs' => 0.00,
        'estado' => 'abierta',
        'fecha_apertura' => now()->toDateString(),
        'hora_apertura' => now()->format('H:i:s'),
    ]);
});

it('no descarga todo el catálogo de productos al iniciar el POS en /pos/datos', function () {
    Producto::create([
        'empresa_id' => $this->empresa->id,
        'categoria_id' => $this->categoria->id,
        'tipo' => 'producto',
        'codigo_interno' => 'SKU-40K-01',
        'nombre' => 'Producto Pesado Test',
        'unidad_medida' => 'unidad',
        'precio_costo_usd' => 10.00,
        'precio_detal_usd' => 15.00,
        'aplica_iva' => false,
        'aplica_igtf' => false,
        'estado' => true,
    ]);

    $response = $this->actingAs($this->user)
        ->withSession(['empresa_activa_id' => $this->empresa->id])
        ->getJson('/pos/datos');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(0, 'data.productos');
});

it('busca productos en vivo por código de barra y respeta aislamiento multi-empresa', function () {
    $producto = Producto::create([
        'empresa_id' => $this->empresa->id,
        'categoria_id' => $this->categoria->id,
        'tipo' => 'producto',
        'codigo_interno' => 'SKU-BAR-100',
        'nombre' => 'Licuadora Industrial',
        'unidad_medida' => 'unidad',
        'precio_costo_usd' => 40.00,
        'precio_detal_usd' => 60.00,
        'aplica_iva' => false,
        'aplica_igtf' => false,
        'estado' => true,
    ]);

    ProductoCodigoBarra::create([
        'producto_id' => $producto->id,
        'empresa_id' => $this->empresa->id,
        'codigo_barra' => '7591234567890',
        'es_principal' => true,
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $producto->id,
        'almacen_id' => $this->almacen->id,
        'cantidad_actual' => 5,
        'cantidad_reservada' => 0,
    ]);

    $otraEmpresa = Empresa::create([
        'rif' => 'J-999888777',
        'nombre' => 'Otra Empresa Ajena',
        'razon_social' => 'Otra Empresa Ajena C.A.',
        'direccion' => 'Calle Ajena',
        'estado' => true,
    ]);

    $otraCat = Categoria::create([
        'empresa_id' => $otraEmpresa->id,
        'codigo' => 'CAT-OTRA',
        'nombre' => 'Otra',
        'estado' => true,
    ]);

    Producto::create([
        'empresa_id' => $otraEmpresa->id,
        'categoria_id' => $otraCat->id,
        'tipo' => 'producto',
        'codigo_interno' => '7591234567890',
        'nombre' => 'Licuadora Otra Empresa',
        'unidad_medida' => 'unidad',
        'precio_costo_usd' => 40.00,
        'precio_detal_usd' => 60.00,
        'aplica_iva' => false,
        'aplica_igtf' => false,
        'estado' => true,
    ]);

    $response = $this->actingAs($this->user)
        ->withSession(['empresa_activa_id' => $this->empresa->id])
        ->getJson('/pos/buscar-productos?termino=7591234567890');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $producto->id)
        ->assertJsonPath('data.0.stock_almacenes.0.cantidad_actual', 5);
});

it('refleja de inmediato la nueva existencia (de 2 a 1) al buscar el producto después de facturar', function () {
    $producto = Producto::create([
        'empresa_id' => $this->empresa->id,
        'categoria_id' => $this->categoria->id,
        'tipo' => 'producto',
        'codigo_interno' => 'SKU-EXIST-02',
        'nombre' => 'Ventilador de Pedestal',
        'unidad_medida' => 'unidad',
        'precio_costo_usd' => 20.00,
        'precio_detal_usd' => 35.00,
        'aplica_iva' => false,
        'aplica_igtf' => false,
        'estado' => true,
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $producto->id,
        'almacen_id' => $this->almacen->id,
        'cantidad_actual' => 2,
        'cantidad_reservada' => 0,
    ]);

    $ventaResponse = $this->actingAs($this->user)
        ->withSession(['empresa_activa_id' => $this->empresa->id])
        ->postJson('/pos/guardar', [
            'cliente_id' => $this->cliente->id,
            'almacen_id' => $this->almacen->id,
            'caja_turno_id' => $this->turno->id,
            'tipo_venta' => 'detal',
            'tasa_cambio' => 100.00,
            'condicion_pago' => 'contado',
            'items' => [
                [
                    'producto_id' => $producto->id,
                    'tipo_item' => 'producto',
                    'cantidad' => 1,
                    'precio_unitario_usd' => 35.00,
                    'descuento_porcentaje' => 0,
                    'descuento_usd' => 0,
                    'almacen_id' => $this->almacen->id,
                ],
            ],
            'pagos' => [
                [
                    'metodo_pago_id' => $this->metodoPago->id,
                    'moneda' => 'USD',
                    'tasa_cambio' => 100.00,
                    'monto' => 35.00,
                ],
            ],
        ]);

    $ventaResponse->assertOk()->assertJsonPath('success', true);

    $busquedaDespues = $this->actingAs($this->user)
        ->withSession(['empresa_activa_id' => $this->empresa->id])
        ->getJson('/pos/buscar-productos?termino=SKU-EXIST-02');

    $busquedaDespues->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.0.id', $producto->id)
        ->assertJsonPath('data.0.stock_almacenes.0.cantidad_actual', 1);
});

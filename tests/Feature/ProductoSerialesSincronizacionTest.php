<?php

use App\Models\Almacen;
use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\Producto;
use App\Models\ProductoSerial;
use App\Models\ProductoStockAlmacen;
use App\Models\User;
use App\Service\Empresa\ProductoClass;
use App\Service\Inventario\KardexClass;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $this->empresa = Empresa::create([
        'rif' => 'J-887766554',
        'nombre' => 'Empresa Seriales Test',
        'razon_social' => 'Empresa Seriales Test C.A.',
        'direccion' => 'Av. Prueba 123',
        'estado' => true,
    ]);

    $this->user = User::create([
        'name' => 'V-88776655',
        'nombre' => 'Admin',
        'apellido' => 'Seriales',
        'email' => 'admin.seriales@test.com',
        'password' => bcrypt('password123'),
        'estado' => true,
    ]);
    $this->user->empresas()->attach($this->empresa->id, ['es_predeterminada' => true, 'estado' => true]);

    $permisoEditar = Permission::firstOrCreate(['name' => 'productos.editar', 'guard_name' => 'web']);
    $this->user->givePermissionTo($permisoEditar);

    $this->almacenOrigen = Almacen::create([
        'empresa_id' => $this->empresa->id,
        'codigo' => 'DEP-05',
        'nombre' => 'DEPOSITO CINCO',
        'estado' => true,
    ]);

    $this->almacenDestino = Almacen::create([
        'empresa_id' => $this->empresa->id,
        'codigo' => 'PISO-01',
        'nombre' => 'PISO DE VENTA',
        'estado' => true,
    ]);

    $this->categoria = Categoria::create([
        'empresa_id' => $this->empresa->id,
        'codigo' => 'CAT-AIR',
        'nombre' => 'Aires',
        'estado' => true,
    ]);

    $this->producto = Producto::create([
        'empresa_id' => $this->empresa->id,
        'categoria_id' => $this->categoria->id,
        'tipo' => 'producto',
        'codigo_interno' => 'AIR-638',
        'nombre' => 'AIRE DE VENTANA 12BTU TEST',
        'unidad_medida' => 'unidad',
        'precio_costo_usd' => 180.00,
        'precio_detal_usd' => 230.00,
        'maneja_seriales' => true,
        'aplica_iva' => true,
        'iva_porcentaje' => 16.00,
        'aplica_igtf' => false,
        'estado' => true,
    ]);
});

it('permite actualizar un producto con seriales vendidos sin alterar los vendidos y transfiriendo stock de los disponibles reasignados', function () {
    $serialVendido = ProductoSerial::create([
        'empresa_id' => $this->empresa->id,
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'numero_serial' => 'SN-VENDIDO-01',
        'estado' => 'vendido',
    ]);

    $serialDisponible = ProductoSerial::create([
        'empresa_id' => $this->empresa->id,
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'numero_serial' => 'SN-DISP-01',
        'estado' => 'disponible',
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'cantidad_actual' => 1,
        'cantidad_reservada' => 0,
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenDestino->id,
        'cantidad_actual' => 0,
        'cantidad_reservada' => 0,
    ]);

    $response = $this->actingAs($this->user)
        ->withSession(['empresa_activa_id' => $this->empresa->id])
        ->putJson("/productos/actualizar/{$this->producto->id}", [
            'tipo' => 'producto',
            'categoria_id' => $this->categoria->id,
            'codigo_interno' => $this->producto->codigo_interno,
            'nombre' => $this->producto->nombre,
            'unidad_medida' => 'unidad',
            'maneja_seriales' => true,
            'aplica_iva' => true,
            'iva_porcentaje' => 16,
            'aplica_igtf' => false,
            'seriales' => [
                [
                    'id' => $serialVendido->id,
                    'numero_serial' => 'SN-INTENTO-CAMBIO',
                    'almacen_id' => $this->almacenDestino->id,
                    'estado' => 'vendido',
                ],
                [
                    'id' => $serialDisponible->id,
                    'numero_serial' => 'SN-DISP-01',
                    'almacen_id' => $this->almacenDestino->id,
                    'estado' => 'disponible',
                ],
            ],
        ]);

    $response->assertOk();

    $serialVendido->refresh();
    $serialDisponible->refresh();

    expect($serialVendido->numero_serial)->toBe('SN-VENDIDO-01');
    expect($serialVendido->almacen_id)->toBe($this->almacenOrigen->id);
    expect($serialDisponible->almacen_id)->toBe($this->almacenDestino->id);

    $stockOrigen = ProductoStockAlmacen::where('producto_id', $this->producto->id)
        ->where('almacen_id', $this->almacenOrigen->id)
        ->value('cantidad_actual');
    $stockDestino = ProductoStockAlmacen::where('producto_id', $this->producto->id)
        ->where('almacen_id', $this->almacenDestino->id)
        ->value('cantidad_actual');

    expect((float) $stockOrigen)->toBe(0.0);
    expect((float) $stockDestino)->toBe(1.0);
});

it('no duplica stock en destino al reasignar un serial desincronizado cuyo almacén origen ya tiene stock 0', function () {
    $serialDesincronizado = ProductoSerial::create([
        'empresa_id' => $this->empresa->id,
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'numero_serial' => 'SN-DESYNC-01',
        'estado' => 'disponible',
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'cantidad_actual' => 0,
        'cantidad_reservada' => 0,
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenDestino->id,
        'cantidad_actual' => 1,
        'cantidad_reservada' => 0,
    ]);

    app(ProductoClass::class)->actualizar([
        'tipo' => 'producto',
        'categoria_id' => $this->categoria->id,
        'codigo_interno' => $this->producto->codigo_interno,
        'nombre' => $this->producto->nombre,
        'unidad_medida' => 'unidad',
        'maneja_seriales' => true,
        'aplica_iva' => true,
        'iva_porcentaje' => 16,
        'aplica_igtf' => false,
        'seriales' => [
            [
                'id' => $serialDesincronizado->id,
                'numero_serial' => 'SN-DESYNC-01',
                'almacen_id' => $this->almacenDestino->id,
                'estado' => 'disponible',
            ],
        ],
    ], $this->producto->id, $this->empresa->id);

    $serialDesincronizado->refresh();
    expect($serialDesincronizado->almacen_id)->toBe($this->almacenDestino->id);

    $stockDestino = ProductoStockAlmacen::where('producto_id', $this->producto->id)
        ->where('almacen_id', $this->almacenDestino->id)
        ->value('cantidad_actual');
    expect((float) $stockDestino)->toBe(1.0);
});

it('sincroniza el almacén de los seriales disponibles al procesar un traslado de inventario', function () {
    $serialVendido = ProductoSerial::create([
        'empresa_id' => $this->empresa->id,
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'numero_serial' => 'SN-TRAS-VENDIDO',
        'estado' => 'vendido',
    ]);

    $serial1 = ProductoSerial::create([
        'empresa_id' => $this->empresa->id,
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'numero_serial' => 'SN-TRAS-01',
        'estado' => 'disponible',
    ]);

    $serial2 = ProductoSerial::create([
        'empresa_id' => $this->empresa->id,
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'numero_serial' => 'SN-TRAS-02',
        'estado' => 'disponible',
    ]);

    $serial3 = ProductoSerial::create([
        'empresa_id' => $this->empresa->id,
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'numero_serial' => 'SN-TRAS-03',
        'estado' => 'disponible',
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'cantidad_actual' => 3,
        'cantidad_reservada' => 0,
    ]);

    ProductoStockAlmacen::create([
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenDestino->id,
        'cantidad_actual' => 0,
        'cantidad_reservada' => 0,
    ]);

    app(KardexClass::class)->procesarTraslado([
        'almacen_origen_id' => $this->almacenOrigen->id,
        'almacen_destino_id' => $this->almacenDestino->id,
        'motivo' => 'Reposición a piso de venta',
        'detalles' => [
            [
                'producto_id' => $this->producto->id,
                'cantidad' => 2,
            ],
        ],
    ], $this->empresa->id, $this->user->id);

    $serialVendido->refresh();
    $serial1->refresh();
    $serial2->refresh();
    $serial3->refresh();

    expect($serialVendido->almacen_id)->toBe($this->almacenOrigen->id);
    expect($serial1->almacen_id)->toBe($this->almacenDestino->id);
    expect($serial2->almacen_id)->toBe($this->almacenDestino->id);
    expect($serial3->almacen_id)->toBe($this->almacenOrigen->id);

    $stockOrigen = ProductoStockAlmacen::where('producto_id', $this->producto->id)
        ->where('almacen_id', $this->almacenOrigen->id)
        ->value('cantidad_actual');
    $stockDestino = ProductoStockAlmacen::where('producto_id', $this->producto->id)
        ->where('almacen_id', $this->almacenDestino->id)
        ->value('cantidad_actual');

    expect((float) $stockOrigen)->toBe(1.0);
    expect((float) $stockDestino)->toBe(2.0);
});

it('reconcilia el stock del almacén con los seriales disponibles excluyendo los vendidos al actualizar el producto', function () {
    $seriales = [];
    for ($i = 1; $i <= 4; $i++) {
        $seriales[] = ProductoSerial::create([
            'empresa_id' => $this->empresa->id,
            'producto_id' => $this->producto->id,
            'almacen_id' => $this->almacenOrigen->id,
            'numero_serial' => "SN-AIR-DISP-0{$i}",
            'estado' => 'disponible',
        ]);
    }

    for ($i = 1; $i <= 2; $i++) {
        $seriales[] = ProductoSerial::create([
            'empresa_id' => $this->empresa->id,
            'producto_id' => $this->producto->id,
            'almacen_id' => $this->almacenOrigen->id,
            'numero_serial' => "SN-AIR-VEND-0{$i}",
            'estado' => 'vendido',
        ]);
    }

    ProductoStockAlmacen::create([
        'producto_id' => $this->producto->id,
        'almacen_id' => $this->almacenOrigen->id,
        'cantidad_actual' => 6,
        'cantidad_reservada' => 0,
    ]);

    app(ProductoClass::class)->actualizar([
        'tipo' => 'producto',
        'categoria_id' => $this->categoria->id,
        'codigo_interno' => $this->producto->codigo_interno,
        'nombre' => $this->producto->nombre,
        'unidad_medida' => 'unidad',
        'maneja_seriales' => true,
        'aplica_iva' => true,
        'iva_porcentaje' => 16,
        'aplica_igtf' => false,
        'seriales' => collect($seriales)->map(fn (ProductoSerial $s) => [
            'id' => $s->id,
            'numero_serial' => $s->numero_serial,
            'almacen_id' => $s->almacen_id,
            'estado' => $s->estado,
        ])->all(),
    ], $this->producto->id, $this->empresa->id);

    $stockActual = ProductoStockAlmacen::where('producto_id', $this->producto->id)
        ->where('almacen_id', $this->almacenOrigen->id)
        ->value('cantidad_actual');

    expect((float) $stockActual)->toBe(4.0);
});

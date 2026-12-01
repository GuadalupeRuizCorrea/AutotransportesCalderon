<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;

use App\Models\Contrato;
use App\Models\Vehiculo;
use App\Models\Categoria;
use App\Models\User;

use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// PRUEBA INDEX: Consultar contratos
test('index', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    Contrato::factory(3)->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $response = $this->getJson('/api/contratos');

    // dd($response->json());

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos',
                ]
            ]
        ]);
});


// PRUEBA SHOW: Consultar un contrato
test('show', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $contrato = Contrato::factory()->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $response = $this->getJson(
        "/api/contratos/{$contrato->id}"
    );

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);
});


// PRUEBA STORE: Empleado crea contrato
test('store', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $empleado = User::factory()->create()
        ->assignRole('Empleado');

    Sanctum::actingAs($empleado);

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $data = [
        'nombre_empresa' => 'Empresa Test',
        'tipo_renta' => 'Mensual',
        'vehiculo_id' => $vehiculo->id,
        'fecha_inicio' => '2027-01-10',
        'fecha_fin' => '2027-02-10',
        'monto' => 90000,
        'estado' => 'Pendiente',
    ];

    $response = $this->postJson('/api/contratos', $data);

    // dd($response->json());

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('contratos', [
        'nombre_empresa' => 'Empresa Test',
        'vehiculo_id' => $vehiculo->id,
        'usuario_id' => $empleado->id,
    ]);
});


// PRUEBA UPDATE: Gerente actualiza su contrato
test('update', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $gerente = User::factory()->create()
        ->assignRole('Gerente');

    Sanctum::actingAs($gerente);

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $contrato = Contrato::factory()->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $contrato->usuario_id = $gerente->id;
    $contrato->save();

    $data = [
        'nombre_empresa' => 'Empresa Actualizada',
        'tipo_renta' => 'Mensual',
        'vehiculo_id' => $vehiculo->id,
        'fecha_inicio' => '2027-01-10',
        'fecha_fin' => '2027-02-10',
        'monto' => 95000,
        'estado' => 'Pendiente',
    ];

    $response = $this->putJson(
        "/api/contratos/{$contrato->id}",
        $data
    );

    // dd($response->json());

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseHas('contratos', [
        'id' => $contrato->id,
        'nombre_empresa' => 'Empresa Actualizada',
        'monto' => 95000,
    ]);
});


// PRUEBA DESTROY: Administrador elimina contrato propio
test('destroy', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $administrador = User::factory()->create()
        ->assignRole('Administrador');

    Sanctum::actingAs($administrador);

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $contrato = Contrato::factory()->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $contrato->usuario_id = $administrador->id;
    $contrato->save();

    $response = $this->deleteJson(
        "/api/contratos/{$contrato->id}"
    );

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonFragment([
            'mensaje' => 'Contrato eliminado correctamente.',
        ]);

    $this->assertDatabaseMissing('contratos', [
        'id' => $contrato->id,
    ]);
});


// PRUEBA: Gerente no puede eliminar contrato
test('destroy_gerente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $gerente = User::factory()->create()
        ->assignRole('Gerente');

    Sanctum::actingAs($gerente);

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $contrato = Contrato::factory()->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $contrato->usuario_id = $gerente->id;
    $contrato->save();

    $response = $this->deleteJson(
        "/api/contratos/{$contrato->id}"
    );

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('contratos', [
        'id' => $contrato->id,
    ]);
});


// PRUEBA: Gerente no actualiza contrato ajeno
test('update_gerente_contrato_ajeno', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $administrador = User::factory()->create()
        ->assignRole('Administrador');

    $gerente = User::factory()->create()
        ->assignRole('Gerente');

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $contrato = Contrato::factory()->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $contrato->usuario_id = $administrador->id;
    $contrato->save();

    $montoOriginal = $contrato->monto;

    Sanctum::actingAs($gerente);

    $data = [
        'nombre_empresa' => 'Intento de Modificacion',
        'tipo_renta' => 'Mensual',
        'vehiculo_id' => $vehiculo->id,
        'fecha_inicio' => '2027-01-10',
        'fecha_fin' => '2027-02-10',
        'monto' => 100000,
        'estado' => 'Pendiente',
    ];

    $response = $this->putJson(
        "/api/contratos/{$contrato->id}",
        $data
    );

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('contratos', [
        'id' => $contrato->id,
        'usuario_id' => $administrador->id,
    ]);

    $this->assertEquals(
        $montoOriginal,
        $contrato->fresh()->monto
    );
});


// PRUEBA: Empleado no puede actualizar contrato
test('update_empleado', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $empleado = User::factory()->create()
        ->assignRole('Empleado');

    Sanctum::actingAs($empleado);

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $contrato = Contrato::factory()->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $contrato->usuario_id = $empleado->id;
    $contrato->save();

    $data = [
        'nombre_empresa' => 'Empresa Prohibida',
        'tipo_renta' => 'Mensual',
        'vehiculo_id' => $vehiculo->id,
        'fecha_inicio' => '2027-01-10',
        'fecha_fin' => '2027-02-10',
        'monto' => 100000,
        'estado' => 'Pendiente',
    ];

    $response = $this->putJson(
        "/api/contratos/{$contrato->id}",
        $data
    );

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseMissing('contratos', [
        'id' => $contrato->id,
        'nombre_empresa' => 'Empresa Prohibida',
    ]);
});


// PRUEBA: Cliente no puede crear contrato
test('store_cliente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $data = [
        'nombre_empresa' => 'Empresa No Autorizada',
        'tipo_renta' => 'Mensual',
        'vehiculo_id' => $vehiculo->id,
        'fecha_inicio' => '2027-01-10',
        'fecha_fin' => '2027-02-10',
        'monto' => 50000,
        'estado' => 'Pendiente',
    ];

    $response = $this->postJson('/api/contratos', $data);

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseMissing('contratos', [
        'nombre_empresa' => 'Empresa No Autorizada',
    ]);
});

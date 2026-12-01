<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;

use App\Models\Vehiculo;
use App\Models\Categoria;
use App\Models\Contrato;
use App\Models\User;

use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// PRUEBA INDEX: Consultar vehiculos
test('index', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $categoria = Categoria::factory()->create();

    Vehiculo::factory(3)->create([
        'categoria_id' => $categoria->id,
    ]);

    $response = $this->getJson('/api/vehiculos');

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


// PRUEBA SHOW: Consultar un vehiculo
test('show', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $response = $this->getJson(
        "/api/vehiculos/{$vehiculo->id}"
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


// PRUEBA STORE: Crear vehiculo
test('store', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Administrador')
    );

    $categoria = Categoria::factory()->create();

    $data = [
        'nombre' => 'Autobus Test',
        'marca' => 'Mercedes-Benz',
        'modelo' => 'Sprinter',
        'anio' => 2025,
        'placas' => 'TEST-VEH-001',
        'capacidad' => 20,
        'precio_renta' => 15000,
        'estado' => 'Disponible',
        'categoria_id' => $categoria->id,
    ];

    $response = $this->postJson('/api/vehiculos', $data);

    // dd($response->json());

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('vehiculos', [
        'nombre' => 'Autobus Test',
        'placas' => 'TEST-VEH-001',
        'categoria_id' => $categoria->id,
    ]);
});


// PRUEBA UPDATE: Gerente actualiza vehiculo
test('update', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Gerente')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $data = [
        'nombre' => 'Autobus Actualizado',
        'marca' => 'Mercedes-Benz',
        'modelo' => 'Sprinter',
        'anio' => 2025,
        'placas' => 'TEST-VEH-002',
        'capacidad' => 25,
        'precio_renta' => 17000,
        'estado' => 'Disponible',
        'categoria_id' => $categoria->id,
    ];

    $response = $this->putJson(
        "/api/vehiculos/{$vehiculo->id}",
        $data
    );

    // dd($response->json());

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseHas('vehiculos', [
        'id' => $vehiculo->id,
        'nombre' => 'Autobus Actualizado',
        'capacidad' => 25,
    ]);
});


// PRUEBA DESTROY: Administrador elimina vehiculo
test('destroy', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Administrador')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $response = $this->deleteJson(
        "/api/vehiculos/{$vehiculo->id}"
    );

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('vehiculos', [
        'id' => $vehiculo->id,
    ]);
});


// PRUEBA: Gerente no puede eliminar vehiculo
test('destroy_gerente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Gerente')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $response = $this->deleteJson(
        "/api/vehiculos/{$vehiculo->id}"
    );

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('vehiculos', [
        'id' => $vehiculo->id,
    ]);
});


// PRUEBA: Empleado no puede actualizar vehiculo
test('update_empleado', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Empleado')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    $nombreOriginal = $vehiculo->nombre;

    $data = [
        'nombre' => 'Vehiculo No Autorizado',
        'marca' => 'Mercedes-Benz',
        'modelo' => 'Sprinter',
        'anio' => 2025,
        'placas' => 'TEST-VEH-003',
        'capacidad' => 20,
        'precio_renta' => 15000,
        'estado' => 'Disponible',
        'categoria_id' => $categoria->id,
    ];

    $response = $this->putJson(
        "/api/vehiculos/{$vehiculo->id}",
        $data
    );

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('vehiculos', [
        'id' => $vehiculo->id,
        'nombre' => $nombreOriginal,
    ]);
});


// PRUEBA: Cliente no puede crear vehiculo
test('store_cliente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $categoria = Categoria::factory()->create();

    $data = [
        'nombre' => 'Vehiculo Prohibido',
        'marca' => 'Mercedes-Benz',
        'modelo' => 'Sprinter',
        'anio' => 2025,
        'placas' => 'TEST-VEH-004',
        'capacidad' => 20,
        'precio_renta' => 15000,
        'estado' => 'Disponible',
        'categoria_id' => $categoria->id,
    ];

    $response = $this->postJson('/api/vehiculos', $data);

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseMissing('vehiculos', [
        'placas' => 'TEST-VEH-004',
    ]);
});


// PRUEBA: No eliminar vehiculo con contratos
test('destroy_con_contrato', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Administrador')
    );

    $categoria = Categoria::factory()->create();

    $vehiculo = Vehiculo::factory()->create([
        'categoria_id' => $categoria->id,
    ]);

    Contrato::factory()->create([
        'vehiculo_id' => $vehiculo->id,
    ]);

    $response = $this->deleteJson(
        "/api/vehiculos/{$vehiculo->id}"
    );

    $response->assertStatus(Response::HTTP_CONFLICT);

    $this->assertDatabaseHas('vehiculos', [
        'id' => $vehiculo->id,
    ]);
});

<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;

use App\Models\Servicio;
use App\Models\User;

use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// PRUEBA INDEX: Consultar servicios
test('index', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    Servicio::factory(3)->create();

    $response = $this->getJson('/api/servicios');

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


// PRUEBA SHOW: Consultar un servicio
test('show', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $servicio = Servicio::factory()->create();

    $response = $this->getJson(
        "/api/servicios/{$servicio->id}"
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


// PRUEBA STORE: Crear servicio
test('store', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Administrador')
    );

    $data = [
        'nombre' => 'Servicio Test',
        'descripcion' => $this->faker->sentence,
    ];

    $response = $this->postJson('/api/servicios', $data);

    // dd($response->json());

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('servicios', [
        'nombre' => 'Servicio Test',
    ]);
});


// PRUEBA UPDATE: Gerente actualiza servicio
test('update', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Gerente')
    );

    $servicio = Servicio::factory()->create();

    $data = [
        'nombre' => 'Servicio Actualizado',
        'descripcion' => 'Descripcion actualizada',
    ];

    $response = $this->putJson(
        "/api/servicios/{$servicio->id}",
        $data
    );

    // dd($response->json());

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseHas('servicios', [
        'id' => $servicio->id,
        'nombre' => 'Servicio Actualizado',
        'descripcion' => 'Descripcion actualizada',
    ]);
});


// PRUEBA DESTROY: Administrador elimina servicio
test('destroy', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Administrador')
    );

    $servicio = Servicio::factory()->create();

    $response = $this->deleteJson(
        "/api/servicios/{$servicio->id}"
    );

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('servicios', [
        'id' => $servicio->id,
    ]);
});


// PRUEBA: Gerente no puede eliminar servicio
test('destroy_gerente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Gerente')
    );

    $servicio = Servicio::factory()->create();

    $response = $this->deleteJson(
        "/api/servicios/{$servicio->id}"
    );

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('servicios', [
        'id' => $servicio->id,
    ]);
});


// PRUEBA: Empleado puede crear servicio
test('store_empleado', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Empleado')
    );

    $data = [
        'nombre' => 'Servicio Empleado',
        'descripcion' => 'Creado desde una prueba',
    ];

    $response = $this->postJson('/api/servicios', $data);

    $response->assertStatus(Response::HTTP_CREATED);

    $this->assertDatabaseHas('servicios', [
        'nombre' => 'Servicio Empleado',
    ]);
});


// PRUEBA: Empleado no puede actualizar servicio
test('update_empleado', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Empleado')
    );

    $servicio = Servicio::factory()->create();

    $nombreOriginal = $servicio->nombre;

    $data = [
        'nombre' => 'Cambio Prohibido',
        'descripcion' => 'No debe actualizar',
    ];

    $response = $this->putJson(
        "/api/servicios/{$servicio->id}",
        $data
    );

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('servicios', [
        'id' => $servicio->id,
        'nombre' => $nombreOriginal,
    ]);
});


// PRUEBA: Cliente no puede crear servicio
test('store_cliente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $data = [
        'nombre' => 'Servicio Prohibido',
        'descripcion' => 'No debe crearse',
    ];

    $response = $this->postJson('/api/servicios', $data);

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseMissing('servicios', [
        'nombre' => 'Servicio Prohibido',
    ]);
});

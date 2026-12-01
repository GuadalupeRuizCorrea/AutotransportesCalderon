<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;

use App\Models\Categoria;
use App\Models\User;

use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// PRUEBA INDEX: Consultar todas las categorias
test('index', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    Categoria::factory(3)->create();

    $response = $this->getJson('/api/categorias');
    //dd($response->json());

    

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


// PRUEBA SHOW: Consultar una categoria
test('show', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $categoria = Categoria::factory()->create();

    $response = $this->getJson(
        "/api/categorias/{$categoria->id}"
    );

     //dd($response->json());

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);
});


// PRUEBA STORE: Crear una categoria
test('store', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Administrador')
    );

    $data = [
        'nombre' => 'Categoria Test',
        'descripcion' => $this->faker->sentence,
    ];

    $response = $this->postJson('/api/categorias', $data);

     //dd($response->json());

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('categorias', [
        'nombre' => 'Categoria Test',
    ]);
});


// PRUEBA UPDATE: Actualizar una categoria
test('update', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Gerente')
    );

    $categoria = Categoria::factory()->create();

    $data = [
        'nombre' => 'Categoria Actualizada',
        'descripcion' => 'Descripcion actualizada',
    ];

    $response = $this->putJson(
        "/api/categorias/{$categoria->id}",
        $data
    );

    //dd($response->json());

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseHas('categorias', [
        'id' => $categoria->id,
        'nombre' => 'Categoria Actualizada',
        'descripcion' => 'Descripcion actualizada',
    ]);
});


// PRUEBA DESTROY: Eliminar una categoria
test('destroy', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Administrador')
    );

    $categoria = Categoria::factory()->create();

    $response = $this->deleteJson(
        "/api/categorias/{$categoria->id}"
    );

    $response->assertStatus(Response::HTTP_NO_CONTENT);

    $this->assertDatabaseMissing('categorias', [
        'id' => $categoria->id,
    ]);
});


// PRUEBA: Gerente no puede eliminar
test('destroy_gerente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Gerente')
    );

    $categoria = Categoria::factory()->create();

    $response = $this->deleteJson(
        "/api/categorias/{$categoria->id}"
    );

    //dd($response->json());

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseHas('categorias', [
        'id' => $categoria->id,
    ]);
});


// PRUEBA: Empleado no puede actualizar
test('update_empleado', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Empleado')
    );

    $categoria = Categoria::factory()->create();

    $data = [
        'nombre' => 'Cambio No Autorizado',
        'descripcion' => 'Intento de modificacion',
    ];

    $response = $this->putJson(
        "/api/categorias/{$categoria->id}",
        $data
    );
    //dd($response->json());

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseMissing('categorias', [
        'id' => $categoria->id,
        'nombre' => 'Cambio No Autorizado',
    ]);
});


// PRUEBA: Cliente no puede crear categorias
test('store_cliente', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    Sanctum::actingAs(
        User::factory()->create()->assignRole('Cliente')
    );

    $data = [
        'nombre' => 'Categoria Prohibida',
        'descripcion' => 'No debe crearse',
    ];

    $response = $this->postJson('/api/categorias', $data);
    //dd($response->status());
    //dd($response->json());

    $response->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertDatabaseMissing('categorias', [
        'nombre' => 'Categoria Prohibida',
    ]);
});

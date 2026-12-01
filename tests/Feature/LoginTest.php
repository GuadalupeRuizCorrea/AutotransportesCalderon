<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;

use App\Models\User;

uses(RefreshDatabase::class);
uses(WithFaker::class);


// PRUEBA: Login correcto
test('store', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    $user = User::factory()->create([
        'email' => 'gerente@autotransportes.test',
    ])->assignRole('Gerente');

    $data = [
        'correo' => 'gerente@autotransportes.test',
        'contraseña' => 'password',
    ];

    $response = $this->postJson('/api/login', $data);

    // dd($response->json());

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'atributos' => [
                    'id',
                    'nombre',
                    'correo',
                    'roles',
                ],
                'token',
            ]
        ]);

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_type' => User::class,
        'tokenable_id' => $user->id,
    ]);
});


// PRUEBA: Contraseña incorrecta
test('store_contrasena_incorrecta', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    User::factory()->create([
        'email' => 'empleado@autotransportes.test',
    ]);

    $data = [
        'correo' => 'empleado@autotransportes.test',
        'contraseña' => 'contraseña_incorrecta',
    ];

    $response = $this->postJson('/api/login', $data);

    $response->assertStatus(Response::HTTP_UNAUTHORIZED)
        ->assertJsonFragment([
            'message' => 'Credenciales inválidas',
        ]);
});


// PRUEBA: Usuario inexistente
test('store_usuario_inexistente', function () {

    $data = [
        'correo' => 'noexiste@autotransportes.test',
        'contraseña' => 'password',
    ];

    $response = $this->postJson('/api/login', $data);

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});


// PRUEBA: Campos vacios
test('store_campos_vacios', function () {

    $response = $this->postJson('/api/login', []);

    $response->assertStatus(
        Response::HTTP_UNPROCESSABLE_ENTITY
    )->assertJsonValidationErrors([
        'correo',
        'contraseña',
    ]);
});


// PRUEBA: No consultar categorias sin token
test('index_sin_token', function () {

    $response = $this->getJson('/api/categorias');

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});


// PRUEBA: Login genera token para consultar categorias
test('login_con_token', function () {

    $this->artisan('db:seed', ['--class' => 'RolSeeder']);

    User::factory()->create([
        'email' => 'cliente@autotransportes.test',
    ])->assignRole('Cliente');

    $responseLogin = $this->postJson('/api/login', [
        'correo' => 'cliente@autotransportes.test',
        'contraseña' => 'password',
    ]);

    $responseLogin->assertStatus(Response::HTTP_OK);

    $token = $responseLogin->json('data.token');

    $response = $this->withToken($token)
        ->getJson('/api/categorias');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data',
        ]);
});

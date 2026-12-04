<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Vehiculo;
use App\Models\Servicio;
use App\Models\Contrato;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Crear roles y permisos
        $this->call(RolSeeder::class);


        // ADMINISTRADOR
        User::firstOrCreate(
            ['email' => 'admin@autotransportes.test'],
            fn () => User::factory()->make([
                'name' => 'Guadalupe Ruiz',
                'email' => 'admin@autotransportes.test',
            ])->getAttributes()
        )->assignRole('Administrador');


        // GERENTE
        User::firstOrCreate(
            ['email' => 'gerente@autotransportes.test'],
            fn () => User::factory()->make([
                'name' => 'Gerente Calderon',
                'email' => 'gerente@autotransportes.test',
            ])->getAttributes()
        )->assignRole('Gerente');


        // EMPLEADO
        User::firstOrCreate(
            ['email' => 'empleado@autotransportes.test'],
            fn () => User::factory()->make([
                'name' => 'Empleado Calderon',
                'email' => 'empleado@autotransportes.test',
            ])->getAttributes()
        )->assignRole('Empleado');


        // CLIENTE
        User::firstOrCreate(
            ['email' => 'cliente@autotransportes.test'],
            fn () => User::factory()->make([
                'name' => 'Cliente de prueba',
                'email' => 'cliente@autotransportes.test',
            ])->getAttributes()
        )->assignRole('Cliente');


        // Recuperar los usuarios adicionales
        $correosPrincipales = [
            'admin@autotransportes.test',
            'gerente@autotransportes.test',
            'empleado@autotransportes.test',
            'cliente@autotransportes.test',
        ];
        $otrosUsuarios = User::whereNotIn(
            'email',
            $correosPrincipales
        )->get();


        // Crear usuarios ficticios si no existen
        if ($otrosUsuarios->isEmpty()) {

            $otrosUsuarios = User::factory(19)->create([
                'email' => fn () =>
                    'usuario_' . Str::uuid() . '@example.com',
            ]);
        }


        // Asignar roles a usuarios adicionales
        foreach ($otrosUsuarios as $indice => $usuario) {

            if ($usuario->roles()->doesntExist()) {

                if ($indice % 2 === 0) {
                    $usuario->assignRole('Empleado');
                } else {
                    $usuario->assignRole('Cliente');
                }
            }
        }


        // Crear categorias
        if (Categoria::count() === 0) {
            Categoria::factory(5)->create();
        }


        // Crear servicios
        if (Servicio::count() === 0) {
            Servicio::factory(10)->create();
        }


        // Crear vehiculos
        if (Vehiculo::count() === 0) {
            Vehiculo::factory(50)->create();
        }


        // Relacionar vehiculos con servicios
        $vehiculos = Vehiculo::all();
        $servicios = Servicio::all();

        if ($servicios->isNotEmpty()) {

            foreach ($vehiculos as $vehiculo) {

                if ($vehiculo->servicios()->doesntExist()) {

                    $cantidad = rand(
                        1,
                        min(5, $servicios->count())
                    );

                    $vehiculo->servicios()->sync(
                        $servicios->random($cantidad)
                            ->pluck('id')
                            ->toArray()
                    );
                }
            }
        }


        // Crear hasta 5 contratos mensuales
        if ($vehiculos->isNotEmpty()) {

            $mensuales = Contrato::where(
                'tipo_renta',
                'Mensual'
            )->count();

            $faltanMensuales = max(0, 5 - $mensuales);

            if ($faltanMensuales > 0) {

                Contrato::factory($faltanMensuales)
                    ->state(fn () => [
                        'vehiculo_id' => $vehiculos->random()->id,
                        'tipo_renta' => 'Mensual',
                    ])
                    ->create();
            }


            // Crear hasta 5 contratos por trabajo
            $trabajos = Contrato::where(
                'tipo_renta',
                'Por trabajo'
            )->count();

            $faltanTrabajos = max(0, 5 - $trabajos);

            if ($faltanTrabajos > 0) {

                Contrato::factory($faltanTrabajos)
                    ->state(fn () => [
                        'vehiculo_id' => $vehiculos->random()->id,
                        'tipo_renta' => 'Por trabajo',
                    ])
                    ->create();
            }
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * Administrador => CRUD
         * Gerente => CRU
         * Empleado => CR
         * Cliente => R
         */

        // CREAR ROLES

        $admin = Role::firstOrCreate(['name' => 'Administrador']);
        $gerente = Role::firstOrCreate(['name' => 'Gerente']);
        $empleado = Role::firstOrCreate(['name' => 'Empleado']);
        $cliente = Role::firstOrCreate(['name' => 'Cliente']);


        // PERMISOS DE CATEGORIAS

        Permission::firstOrCreate(['name' => 'Crear categorias'])
            ->syncRoles([$admin, $gerente, $empleado]);

        Permission::firstOrCreate(['name' => 'Editar categorias'])
            ->syncRoles([$admin, $gerente]);

        Permission::firstOrCreate(['name' => 'Eliminar categorias'])
            ->syncRoles([$admin]);

        Permission::firstOrCreate(['name' => 'Ver categorias'])
            ->syncRoles([$admin, $gerente, $empleado, $cliente]);


        // PERMISOS DE VEHICULOS

        Permission::firstOrCreate(['name' => 'Crear vehiculos'])
            ->syncRoles([$admin, $gerente, $empleado]);

        Permission::firstOrCreate(['name' => 'Editar vehiculos'])
            ->syncRoles([$admin, $gerente]);

        Permission::firstOrCreate(['name' => 'Eliminar vehiculos'])
            ->syncRoles([$admin]);

        Permission::firstOrCreate(['name' => 'Ver vehiculos'])
            ->syncRoles([$admin, $gerente, $empleado, $cliente]);


        // PERMISOS DE SERVICIOS

        Permission::firstOrCreate(['name' => 'Crear servicios'])
            ->syncRoles([$admin, $gerente, $empleado]);

        Permission::firstOrCreate(['name' => 'Editar servicios'])
            ->syncRoles([$admin, $gerente]);

        Permission::firstOrCreate(['name' => 'Eliminar servicios'])
            ->syncRoles([$admin]);

        Permission::firstOrCreate(['name' => 'Ver servicios'])
            ->syncRoles([$admin, $gerente, $empleado, $cliente]);


        // PERMISOS DE CONTRATOS

        Permission::firstOrCreate(['name' => 'Crear contratos'])
            ->syncRoles([$admin, $gerente, $empleado]);

        Permission::firstOrCreate(['name' => 'Editar contratos'])
            ->syncRoles([$admin, $gerente]);

        Permission::firstOrCreate(['name' => 'Eliminar contratos'])
            ->syncRoles([$admin]);

        Permission::firstOrCreate(['name' => 'Ver contratos'])
            ->syncRoles([$admin, $gerente, $empleado, $cliente]);
    }
}
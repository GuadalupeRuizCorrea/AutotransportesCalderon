<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vehiculo;

class VehiculoPolicy
{
    public function update(User $user, Vehiculo $vehiculo)
    {
        return $user->can('Editar vehiculos');
    }

    public function delete(User $user, Vehiculo $vehiculo)
    {
        return $user->can('Eliminar vehiculos');
    }
}

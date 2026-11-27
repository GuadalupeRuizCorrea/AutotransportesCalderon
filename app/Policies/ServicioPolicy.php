<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Servicio;

class ServicioPolicy
{
    public function update(User $user, Servicio $servicio)
    {
        return $user->can('Editar servicios');
    }

    public function delete(User $user, Servicio $servicio)
    {
        return $user->can('Eliminar servicios');
    }
}

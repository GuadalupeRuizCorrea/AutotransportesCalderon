<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Contrato;

class ContratoPolicy
{
    public function update(User $user, Contrato $contrato)
    {
        return $user->can('Editar contratos')
            && (
                $user->hasRole('Administrador')
                || $user->id === (int) $contrato->usuario_id
            );
    }

    public function delete(User $user, Contrato $contrato)
    {
        return $user->can('Eliminar contratos');
    }
}

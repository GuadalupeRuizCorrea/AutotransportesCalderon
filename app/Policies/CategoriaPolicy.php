<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Categoria;

class CategoriaPolicy
{
    public function update(User $user, Categoria $categoria)
    {
        return $user->can('Editar categorias');
    }

    public function delete(User $user, Categoria $categoria)
    {
        return $user->can('Eliminar categorias');
    }
}

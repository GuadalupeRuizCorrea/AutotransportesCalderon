<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "User",
    type: "object",
    properties: [
        new OA\Property(
            property: "correo",
            type: "string",
            format: "email",
            description: "Correo electrónico del usuario",
            example: "admin@autotransportes.test"
            
        ),
        new OA\Property(
            property: "contraseña",
            type: "string",
            format: "password",
            description: "Contraseña del usuario",
            example: "password"
            
        )
    ]
)]

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */

    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    // Guard utilizado en RolSeeder
    protected $guard_name = 'web';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relación con los contratos registrados
    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'usuario_id');
    }
}

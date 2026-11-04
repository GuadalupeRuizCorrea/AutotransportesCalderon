<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'tipo' => 'categoria',

            'atributos' => [
                'nombre' => $this->nombre,
                'descripcion' => $this->descripcion,
            ],

            'relaciones' => [
                'vehiculos' => VehiculoResource::collection(
                    $this->whenLoaded('vehiculos')
                ),
            ],
        ];
    }
}
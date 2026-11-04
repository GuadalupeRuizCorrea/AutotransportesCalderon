<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehiculoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'tipo' => 'vehiculo',

            'atributos' => [
                'nombre' => $this->nombre,
                'marca' => $this->marca,
                'modelo' => $this->modelo,
                'anio' => $this->anio,
                'placas' => $this->placas,
                'capacidad' => $this->capacidad,
                'precio_renta' => $this->precio_renta,
                'estado' => $this->estado,
                'categoria_id' => $this->categoria_id,
            ],

            'relaciones' => [
                'categoria' => new CategoriaResource(
                    $this->whenLoaded('categoria')
                ),

                'servicios' => ServicioResource::collection(
                    $this->whenLoaded('servicios')
                ),
            ],
        ];
    }
}
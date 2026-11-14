<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContratoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'tipo' => 'contrato',

            'atributos' => [
                'nombre_empresa' => $this->nombre_empresa,

                'tipo_renta' => $this->tipo_renta,

                'vehiculo_id' => $this->vehiculo_id,

                'usuario_id' => $this->usuario_id,

                'fecha_inicio' =>
                    $this->fecha_inicio?->format('Y-m-d'),

                'fecha_fin' =>
                    $this->fecha_fin?->format('Y-m-d'),

                'monto' => $this->monto,

                'estado' => $this->estado,
            ],

            'relaciones' => [
                'vehiculo' => $this->whenLoaded(
                    'vehiculo',
                    function () {
                        return [
                            'id' => $this->vehiculo->id,
                            'nombre' => $this->vehiculo->nombre,
                            'marca' => $this->vehiculo->marca,
                            'modelo' => $this->vehiculo->modelo,
                            'placas' => $this->vehiculo->placas,
                        ];
                    }
                ),

                'usuario' => $this->whenLoaded(
                    'usuario',
                    function () {
                        return $this->usuario
                            ? [
                                'id' => $this->usuario->id,
                                'nombre' => $this->usuario->name,
                            ]
                            : null;
                    }
                ),
            ],
        ];
    }
}
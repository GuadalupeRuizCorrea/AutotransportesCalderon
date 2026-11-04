<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Vehiculo;

class UpdateVehiculoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vehiculo = $this->route('vehiculo');

        $vehiculoId = $vehiculo instanceof Vehiculo
            ? $vehiculo->getKey()
            : $vehiculo;

        return [
            'categoria_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:categorias,id'
            ],

            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'marca' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'modelo' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'anio' => [
                'sometimes',
                'required',
                'integer',
                'between:1990,2100'
            ],

            'placas' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('vehiculos', 'placas')->ignore($vehiculoId)
            ],

            'capacidad' => [
                'sometimes',
                'required',
                'numeric',
                'min:1'
            ],

            'precio_renta' => [
                'sometimes',
                'required',
                'numeric',
                'min:0'
            ],

            'estado' => [
                'sometimes',
                'required',
                Rule::in([
                    'Disponible',
                    'Rentado',
                    'Mantenimiento'
                ])
            ],

            'servicios' => [
                'sometimes',
                'array'
            ],

            'servicios.*' => [
                'integer',
                'distinct',
                'exists:servicios,id'
            ],
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehiculoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria_id' => [
                'required',
                'integer',
                'exists:categorias,id'
            ],

            'nombre' => [
                'required',
                'string',
                'max:255'
            ],

            'marca' => [
                'required',
                'string',
                'max:255'
            ],

            'modelo' => [
                'required',
                'string',
                'max:255'
            ],

            'anio' => [
                'required',
                'integer',
                'between:1990,2100'
            ],

            'placas' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vehiculos', 'placas')
            ],

            'capacidad' => [
                'required',
                'numeric',
                'min:1'
            ],

            'precio_renta' => [
                'required',
                'numeric',
                'min:0'
            ],

            'estado' => [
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
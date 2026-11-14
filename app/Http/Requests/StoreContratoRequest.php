<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContratoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_empresa' => [
                'required',
                'string',
                'max:255',
            ],

            'tipo_renta' => [
                'required',
                Rule::in([
                    'Mensual',
                    'Por trabajo',
                ]),
            ],

            'vehiculo_id' => [
                'required',
                'integer',
                'exists:vehiculos,id',
            ],

            'fecha_inicio' => [
                'required',
                'date_format:Y-m-d',
            ],

            'fecha_fin' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:fecha_inicio',
            ],

            'monto' => [
                'required',
                'numeric',
                'min:0',
            ],

            'estado' => [
                'sometimes',
                'required',
                Rule::in([
                    'Pendiente',
                    'Activa',
                    'Finalizada',
                    'Cancelada',
                ]),
            ],
        ];
    }
}
<?php

namespace App\Http\Requests;

use App\Models\Contrato;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateContratoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_empresa' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'tipo_renta' => [
                'sometimes',
                'required',
                Rule::in([
                    'Mensual',
                    'Por trabajo',
                ]),
            ],

            'vehiculo_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:vehiculos,id',
            ],

            'fecha_inicio' => [
                'sometimes',
                'required',
                'date_format:Y-m-d',
            ],

            'fecha_fin' => [
                'sometimes',
                'required',
                'date_format:Y-m-d',
            ],

            'monto' => [
                'sometimes',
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

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $contrato = $this->route('contrato');

                if (!$contrato instanceof Contrato) {
                    return;
                }

                $inicio = $this->input(
                    'fecha_inicio',
                    $contrato->fecha_inicio->format('Y-m-d')
                );

                $fin = $this->input(
                    'fecha_fin',
                    $contrato->fecha_fin->format('Y-m-d')
                );

                if ($fin < $inicio) {
                    $validator->errors()->add(
                        'fecha_fin',
                        'La fecha de fin no puede ser anterior a la fecha de inicio.'
                    );
                }
            },
        ];
    }
}
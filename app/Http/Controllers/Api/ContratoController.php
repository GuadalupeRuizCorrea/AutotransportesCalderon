<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContratoResource;
use App\Models\Contrato;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

use Symfony\Component\HttpFoundation\Response;

class ContratoController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODOS LOS CONTRATOS
    public function index()
    {
        $this->authorize('Ver contratos', Contrato::class);

        $contratos = Contrato::with([
            'vehiculo',
            'usuario'
        ])->orderByDesc('id')->get();

        return ContratoResource::collection($contratos);
    }


    // CREAR CONTRATO
    public function store(Request $request)
    {
        $this->authorize('Crear contratos', Contrato::class);

        $datos = $request->validate([
            'nombre_empresa' => 'required|string|max:255',

            'tipo_renta' => [
                'required',
                Rule::in(['Mensual', 'Por trabajo']),
            ],

            'vehiculo_id' => 'required|integer|exists:vehiculos,id',

            'fecha_inicio' => 'required|date',

            'fecha_fin' => [
                'required',
                'date',
                'after_or_equal:fecha_inicio',
            ],

            'monto' => 'required|numeric|min:0',

            'estado' => [
                'required',
                Rule::in([
                    'Pendiente',
                    'Activa',
                    'Finalizada',
                    'Cancelada',
                ]),
            ],
        ]);

        // Crear contrato con los datos validados
        $contrato = new Contrato($datos);

        // Identificar al usuario que crea el contrato
        $contrato->usuario_id = $request->user()->id;

        $contrato->save();

        $contrato->load([
            'vehiculo',
            'usuario'
        ]);

        return (new ContratoResource($contrato))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }


    // CONSULTAR UN CONTRATO
    public function show(Contrato $contrato)
    {
        $this->authorize('Ver contratos', Contrato::class);

        $contrato->load([
            'vehiculo',
            'usuario'
        ]);

        return new ContratoResource($contrato);
    }


    // ACTUALIZAR CONTRATO
    public function update(Request $request, Contrato $contrato)
    {
        // Permiso de Spatie
        $this->authorize('Editar contratos', Contrato::class);

        // Verificar ContratoPolicy
        $this->authorize('update', $contrato);

        $datos = $request->validate([
            'nombre_empresa' => 'sometimes|required|string|max:255',

            'tipo_renta' => [
                'sometimes',
                'required',
                Rule::in(['Mensual', 'Por trabajo']),
            ],

            'vehiculo_id' => 'sometimes|required|integer|exists:vehiculos,id',

            'fecha_inicio' => 'sometimes|required|date',

            'fecha_fin' => 'sometimes|required|date',

            'monto' => 'sometimes|required|numeric|min:0',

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
        ]);

        // Comprobar las fechas, incluso en cambios parciales
        $inicio = $datos['fecha_inicio']
            ?? $contrato->fecha_inicio;

        $fin = $datos['fecha_fin']
            ?? $contrato->fecha_fin;

        if (
            $inicio &&
            $fin &&
            Carbon::parse($fin)->lt(Carbon::parse($inicio))
        ) {
            throw ValidationException::withMessages([
                'fecha_fin' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
            ]);
        }

        $contrato->update($datos);

        $contrato->load([
            'vehiculo',
            'usuario'
        ]);

        return (new ContratoResource($contrato))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }


    // ELIMINAR CONTRATO
    public function destroy(Contrato $contrato)
    {
        // Permiso de Spatie
        $this->authorize('Eliminar contratos', Contrato::class);

        // Verificar ContratoPolicy
        $this->authorize('delete', $contrato);

        $contrato->delete();

        return response()->json([
            'mensaje' => 'Contrato eliminado correctamente.',
        ], Response::HTTP_OK);
    }
}

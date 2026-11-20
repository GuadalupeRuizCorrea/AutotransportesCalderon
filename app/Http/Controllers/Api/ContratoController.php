<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contrato;
use App\Http\Requests\StoreContratoRequest;
use App\Http\Requests\UpdateContratoRequest;
use App\Http\Resources\ContratoResource;
use App\Http\Resources\ContratoCollection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class ContratoController extends Controller
{
    use AuthorizesRequests;

    // Consultar todos los contratos
    public function index()
    {
        $this->authorize('Ver contratos', Contrato::class);

        $contratos = Contrato::with([
            'vehiculo',
            'usuario'
        ])->orderByDesc('id')->get();

        return new ContratoCollection($contratos);
    }

    // Consultar un contrato
    public function show(Contrato $contrato)
    {
        $this->authorize('Ver contratos', Contrato::class);

        $contrato->load([
            'vehiculo',
            'usuario'
        ]);

        return new ContratoResource($contrato);
    }

    // Crear contrato
    public function store(StoreContratoRequest $request)
    {
        $this->authorize('Crear contratos', Contrato::class);

        $contrato = new Contrato(
            $request->validated()
        );

        // Asignar el usuario que registra el contrato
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

    // Actualizar contrato
    public function update(
        UpdateContratoRequest $request,
        Contrato $contrato
    ) {
        $this->authorize('Editar contratos', Contrato::class);

        $contrato->update(
            $request->validated()
        );

        $contrato->load([
            'vehiculo',
            'usuario'
        ]);

        return (new ContratoResource($contrato))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    // Eliminar contrato
    public function destroy(Contrato $contrato)
    {
        $this->authorize('Eliminar contratos', Contrato::class);

        $contrato->delete();

        return response()->json([
            'mensaje' => 'Contrato eliminado correctamente.'
        ], Response::HTTP_OK);
    }
}
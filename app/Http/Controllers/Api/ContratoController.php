<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contrato;
use App\Http\Requests\StoreContratoRequest;
use App\Http\Requests\UpdateContratoRequest;
use App\Http\Resources\ContratoResource;
use App\Http\Resources\ContratoCollection;

class ContratoController extends Controller
{
    // Mostrar todos los contratos
    public function index()
    {
        $contratos = Contrato::with([
            'vehiculo',
            'usuario'
        ])->orderByDesc('id')->get();

        return new ContratoCollection($contratos);
    }

    // Crear un contrato
    public function store(StoreContratoRequest $request)
    {
        $contrato = new Contrato($request->validated());

        // Se asigna automáticamente si hay usuario autenticado
        $contrato->usuario_id = $request->user()?->id;

        $contrato->save();

        $contrato->load(['vehiculo', 'usuario']);

        return (new ContratoResource($contrato))
            ->response()
            ->setStatusCode(201);
    }

    // Mostrar un contrato específico
    public function show(Contrato $contrato)
    {
        $contrato->load(['vehiculo', 'usuario']);

        return new ContratoResource($contrato);
    }

    // Actualizar un contrato
    public function update(
        UpdateContratoRequest $request,
        Contrato $contrato
    ) {
        $contrato->update($request->validated());

        $contrato->load(['vehiculo', 'usuario']);

        return new ContratoResource($contrato);
    }

    // Eliminar un contrato
    public function destroy(Contrato $contrato)
    {
        $contrato->delete();

        return response()->json([
            'mensaje' => 'Contrato eliminado correctamente.'
        ], 200);
    }
}
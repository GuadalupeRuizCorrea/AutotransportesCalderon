<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use App\Http\Resources\ServicioResource;
use App\Http\Resources\ServicioCollection;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::with('vehiculos')->get();

        return new ServicioCollection($servicios);
    }

    public function store(StoreServicioRequest $request)
    {
        $servicio = Servicio::create($request->validated());

        return (new ServicioResource($servicio))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Servicio $servicio)
    {
        $servicio->load('vehiculos');

        return new ServicioResource($servicio);
    }

    public function update(
        UpdateServicioRequest $request,
        Servicio $servicio
    ) {
        $servicio->update($request->validated());

        return new ServicioResource($servicio);
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();

        return response()->noContent();
    }
}
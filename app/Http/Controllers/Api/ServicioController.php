<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use App\Http\Resources\ServicioResource;
use App\Http\Resources\ServicioCollection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class ServicioController extends Controller
{
    use AuthorizesRequests;

    // Consultar todos los servicios
    public function index()
    {
        $this->authorize('Ver servicios', Servicio::class);

        $servicios = Servicio::with('vehiculos')->get();

        return new ServicioCollection($servicios);
    }

    // Consultar un servicio
    public function show(Servicio $servicio)
    {
        $this->authorize('Ver servicios', Servicio::class);

        $servicio->load('vehiculos');

        return new ServicioResource($servicio);
    }

    // Crear servicio
    public function store(StoreServicioRequest $request)
    {
        $this->authorize('Crear servicios', Servicio::class);

        $servicio = Servicio::create(
            $request->validated()
        );

        return (new ServicioResource($servicio))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // Actualizar servicio
    public function update(
        UpdateServicioRequest $request,
        Servicio $servicio
    ) {
        $this->authorize('Editar servicios', Servicio::class);

        $servicio->update($request->validated());

        return (new ServicioResource($servicio))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    // Eliminar servicio
    public function destroy(Servicio $servicio)
    {
        $this->authorize('Eliminar servicios', Servicio::class);

        $servicio->delete();

        return response()->json(
            null,
            Response::HTTP_NO_CONTENT
        );
    }
}
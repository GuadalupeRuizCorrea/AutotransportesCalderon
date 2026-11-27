<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServicioResource;
use App\Models\Servicio;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Symfony\Component\HttpFoundation\Response;

class ServicioController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODOS LOS SERVICIOS
    public function index()
    {
        $this->authorize('Ver servicios', Servicio::class);

        $servicios = Servicio::with('vehiculos')->get();

        return ServicioResource::collection($servicios);
    }


    // CREAR SERVICIO
    public function store(Request $request)
    {
        $this->authorize('Crear servicios', Servicio::class);

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $servicio = Servicio::create($datos);

        $servicio->load('vehiculos');

        return (new ServicioResource($servicio))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }


    // CONSULTAR UN SERVICIO
    public function show(Servicio $servicio)
    {
        $this->authorize('Ver servicios', Servicio::class);

        $servicio->load('vehiculos');

        return new ServicioResource($servicio);
    }


    // ACTUALIZAR SERVICIO
    public function update(Request $request, Servicio $servicio)
    {
        // Permiso de Spatie
        $this->authorize('Editar servicios', Servicio::class);

        // Verificar ServicioPolicy
        $this->authorize('update', $servicio);

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
        ]);

        $servicio->update($datos);

        $servicio->load('vehiculos');

        return (new ServicioResource($servicio))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }


    // ELIMINAR SERVICIO
    public function destroy(Servicio $servicio)
    {
        // Permiso de Spatie
        $this->authorize('Eliminar servicios', Servicio::class);

        // Verificar ServicioPolicy
        $this->authorize('delete', $servicio);

        DB::transaction(function () use ($servicio) {
            $servicio->vehiculos()->detach();
            $servicio->delete();
        });

        return response()->noContent();
    }
}

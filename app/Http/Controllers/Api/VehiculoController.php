<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehiculo;
use App\Http\Requests\StoreVehiculoRequest;
use App\Http\Requests\UpdateVehiculoRequest;
use App\Http\Resources\VehiculoResource;
use App\Http\Resources\VehiculoCollection;
use Illuminate\Support\Facades\DB;

class VehiculoController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::with([
            'categoria',
            'servicios'
        ])->get();

        return new VehiculoCollection($vehiculos);
    }

    public function store(StoreVehiculoRequest $request)
    {
        $datos = $request->validated();

        $servicios = $datos['servicios'] ?? [];

        unset($datos['servicios']);

        $vehiculo = DB::transaction(function () use ($datos, $servicios) {
            $vehiculo = Vehiculo::create($datos);

            $vehiculo->servicios()->sync($servicios);

            return $vehiculo;
        });

        $vehiculo->load(['categoria', 'servicios']);

        return (new VehiculoResource($vehiculo))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load(['categoria', 'servicios']);

        return new VehiculoResource($vehiculo);
    }

    public function update(
        UpdateVehiculoRequest $request,
        Vehiculo $vehiculo
    ) {
        $datos = $request->validated();

        $actualizarServicios = array_key_exists('servicios', $datos);

        $servicios = $datos['servicios'] ?? [];

        unset($datos['servicios']);

        DB::transaction(function () use (
            $vehiculo,
            $datos,
            $actualizarServicios,
            $servicios
        ) {
            $vehiculo->update($datos);

            if ($actualizarServicios) {
                $vehiculo->servicios()->sync($servicios);
            }
        });

        $vehiculo->load(['categoria', 'servicios']);

        return new VehiculoResource($vehiculo);
    }

    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->delete();

        return response()->noContent();
    }
}
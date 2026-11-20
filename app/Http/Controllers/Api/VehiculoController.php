<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehiculo;
use App\Models\Contrato;
use App\Http\Requests\StoreVehiculoRequest;
use App\Http\Requests\UpdateVehiculoRequest;
use App\Http\Resources\VehiculoResource;
use App\Http\Resources\VehiculoCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class VehiculoController extends Controller
{
    use AuthorizesRequests;

    // Consultar todos los vehiculos
    public function index()
    {
        $this->authorize('Ver vehiculos', Vehiculo::class);

        $vehiculos = Vehiculo::with([
            'categoria',
            'servicios'
        ])->get();

        return new VehiculoCollection($vehiculos);
    }

    // Consultar un vehiculo
    public function show(Vehiculo $vehiculo)
    {
        $this->authorize('Ver vehiculos', Vehiculo::class);

        $vehiculo->load([
            'categoria',
            'servicios'
        ]);

        return new VehiculoResource($vehiculo);
    }

    // Crear vehiculo
    public function store(StoreVehiculoRequest $request)
    {
        $this->authorize('Crear vehiculos', Vehiculo::class);

        $datos = $request->validated();

        $servicios = $datos['servicios'] ?? [];

        unset($datos['servicios']);

        $vehiculo = DB::transaction(function () use (
            $datos,
            $servicios
        ) {
            $vehiculo = Vehiculo::create($datos);

            $vehiculo->servicios()->sync($servicios);

            return $vehiculo;
        });

        $vehiculo->load([
            'categoria',
            'servicios'
        ]);

        return (new VehiculoResource($vehiculo))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // Actualizar vehiculo
    public function update(
        UpdateVehiculoRequest $request,
        Vehiculo $vehiculo
    ) {
        $this->authorize('Editar vehiculos', Vehiculo::class);

        $datos = $request->validated();

        $actualizarServicios = array_key_exists(
            'servicios',
            $datos
        );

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

        $vehiculo->load([
            'categoria',
            'servicios'
        ]);

        return (new VehiculoResource($vehiculo))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    // Eliminar vehiculo
    public function destroy(Vehiculo $vehiculo)
    {
        $this->authorize('Eliminar vehiculos', Vehiculo::class);

        // Evitar eliminar vehiculos que tengan contratos
        if (Contrato::where('vehiculo_id', $vehiculo->id)->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar el vehiculo porque tiene contratos registrados.'
            ], Response::HTTP_CONFLICT);
        }

        $vehiculo->delete();

        return response()->json(
            null,
            Response::HTTP_NO_CONTENT
        );
    }
}
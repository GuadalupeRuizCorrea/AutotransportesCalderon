<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VehiculoResource;

use App\Models\Vehiculo;
use App\Models\Contrato;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

use Symfony\Component\HttpFoundation\Response;

class VehiculoController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODOS LOS VEHICULOS
    public function index()
    {
        $this->authorize('Ver vehiculos', Vehiculo::class);

        $vehiculos = Vehiculo::with([
            'categoria',
            'servicios'
        ])->get();

        return VehiculoResource::collection($vehiculos);
    }


    // CREAR VEHICULO
    public function store(Request $request)
    {
        $this->authorize('Crear vehiculos', Vehiculo::class);

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'anio' => 'required|integer|min:1900|max:2100',
            'placas' => 'required|string|max:50|unique:vehiculos,placas',
            'capacidad' => 'required|integer|min:1',
            'precio_renta' => 'required|numeric|min:0',
            'estado' => 'required|string|max:100',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'servicios' => 'sometimes|array',
            'servicios.*' => 'integer|distinct|exists:servicios,id',
        ]);

        // Separar la relacion muchos a muchos
        $servicios = $datos['servicios'] ?? [];

        unset($datos['servicios']);

        $vehiculo = DB::transaction(function () use (
            $datos,
            $servicios
        ) {
            $nuevoVehiculo = Vehiculo::create($datos);

            $nuevoVehiculo->servicios()->sync($servicios);

            return $nuevoVehiculo;
        });

        $vehiculo->load([
            'categoria',
            'servicios'
        ]);

        return (new VehiculoResource($vehiculo))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }


    // CONSULTAR UN VEHICULO
    public function show(Vehiculo $vehiculo)
    {
        $this->authorize('Ver vehiculos', Vehiculo::class);

        $vehiculo->load([
            'categoria',
            'servicios'
        ]);

        return new VehiculoResource($vehiculo);
    }


    // ACTUALIZAR VEHICULO
    public function update(Request $request, Vehiculo $vehiculo)
    {
        // Permiso de Spatie
        $this->authorize('Editar vehiculos', Vehiculo::class);

        // Verificar VehiculoPolicy
        $this->authorize('update', $vehiculo);

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'marca' => 'sometimes|required|string|max:255',
            'modelo' => 'sometimes|required|string|max:255',
            'anio' => 'sometimes|required|integer|min:1900|max:2100',
            'placas' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('vehiculos', 'placas')
                    ->ignore($vehiculo->id),
            ],
            'capacidad' => 'sometimes|required|integer|min:1',
            'precio_renta' => 'sometimes|required|numeric|min:0',
            'estado' => 'sometimes|required|string|max:100',
            'categoria_id' => 'sometimes|required|integer|exists:categorias,id',
            'servicios' => 'sometimes|array',
            'servicios.*' => 'integer|distinct|exists:servicios,id',
        ]);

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


    // ELIMINAR VEHICULO
    public function destroy(Vehiculo $vehiculo)
    {
        // Permiso de Spatie
        $this->authorize('Eliminar vehiculos', Vehiculo::class);

        // Verificar VehiculoPolicy
        $this->authorize('delete', $vehiculo);

        // No eliminar vehiculos con contratos
        if (
            Contrato::where(
                'vehiculo_id',
                $vehiculo->id
            )->exists()
        ) {
            return response()->json([
                'message' => 'No se puede eliminar el vehiculo porque tiene contratos asociados.',
            ], Response::HTTP_CONFLICT);
        }

        DB::transaction(function () use ($vehiculo) {
            $vehiculo->servicios()->detach();
            $vehiculo->delete();
        });

        return response()->noContent();
    }
}

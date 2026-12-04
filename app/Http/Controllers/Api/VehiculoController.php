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
use OpenApi\Attributes as OA;

class VehiculoController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODOS LOS VEHICULOS

    #[OA\Get(
        path: "/api/vehiculos",
        summary: "Obtener todos los vehiculos",
        tags: ["Vehiculos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Lista de vehiculos"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado")
        ]
    )]

    public function index()
    {
        $this->authorize('Ver vehiculos', Vehiculo::class);

        $vehiculos = Vehiculo::with(['categoria', 'servicios'])->get();

        return VehiculoResource::collection($vehiculos);
    }


    // CREAR VEHICULO

    #[OA\Post(
        path: "/api/vehiculos",
        summary: "Crear un vehiculo",
        tags: ["Vehiculos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    required: ["nombre", "marca", "modelo", "anio", "placas",
                               "capacidad", "precio_renta", "estado", "categoria_id"],
                    properties: [
                        new OA\Property(property: "nombre", type: "string", maxLength: 255, example: "Autobus Ejecutivo"),
                        new OA\Property(property: "marca", type: "string", maxLength: 255, example: "Mercedes-Benz"),
                        new OA\Property(property: "modelo", type: "string", maxLength: 255, example: "Sprinter"),
                        new OA\Property(property: "anio", type: "integer", minimum: 1900, maximum: 2100, example: 2025),
                        new OA\Property(property: "placas", type: "string", maxLength: 50, example: "ABC-123"),
                        new OA\Property(property: "capacidad", type: "integer", minimum: 1, example: 20),
                        new OA\Property(property: "precio_renta", type: "number", minimum: 0, example: 15000),
                        new OA\Property(property: "estado", type: "string", maxLength: 100, example: "Disponible"),
                        new OA\Property(property: "categoria_id", type: "integer", description: "ID de una categoria existente", example: 1),
                        new OA\Property(property: "servicios", type: "array", items: new OA\Items(type: "integer"), uniqueItems: true, example: [1, 2])
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Vehiculo creado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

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

        $vehiculo = DB::transaction(function () use ($datos, $servicios) {
            $nuevoVehiculo = Vehiculo::create($datos);
            $nuevoVehiculo->servicios()->sync($servicios);

            return $nuevoVehiculo;
        });

        $vehiculo->load(['categoria', 'servicios']);

        return (new VehiculoResource($vehiculo))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }


    // CONSULTAR UN VEHICULO

    #[OA\Get(
        path: "/api/vehiculos/{vehiculo}",
        summary: "Obtener un vehiculo",
        tags: ["Vehiculos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "vehiculo", description: "ID del vehiculo", in: "path", 
            required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Vehiculo encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Vehiculo no encontrado")
        ]
    )]

    public function show(Vehiculo $vehiculo)
    {
        $this->authorize('Ver vehiculos', Vehiculo::class);

        $vehiculo->load(['categoria', 'servicios']);

        return new VehiculoResource($vehiculo);
    }


    // ACTUALIZAR VEHICULO

    #[OA\Put(
        path: "/api/vehiculos/{vehiculo}",
        summary: "Actualizar un vehiculo",
        tags: ["Vehiculos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "vehiculo", description: "ID del vehiculo", in: "path", 
            required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "nombre", type: "string", maxLength: 255, example: "Autobus Ejecutivo Actualizado"),
                        new OA\Property(property: "marca", type: "string", maxLength: 255, example: "Mercedes-Benz"),
                        new OA\Property(property: "modelo", type: "string", maxLength: 255, example: "Sprinter"),
                        new OA\Property(property: "anio", type: "integer", minimum: 1900, maximum: 2100, example: 2025),
                        new OA\Property(property: "placas", type: "string", maxLength: 50, example: "ABC-123"),
                        new OA\Property(property: "capacidad", type: "integer", minimum: 1, example: 25),
                        new OA\Property(property: "precio_renta", type: "number", minimum: 0, example: 18000),
                        new OA\Property(property: "estado", type: "string", maxLength: 100, example: "Disponible"),
                        new OA\Property(property: "categoria_id", type: "integer", description: "ID de una categoria existente", example: 1),
                        new OA\Property(property: "servicios", type: "array", items: new OA\Items(type: "integer"), uniqueItems: true, example: [1, 2])
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Vehiculo actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Vehiculo no encontrado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    #[OA\Patch(
        path: "/api/vehiculos/{vehiculo}",
        summary: "Actualizar parcialmente un vehiculo",
        tags: ["Vehiculos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "vehiculo", description: "ID del vehiculo", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "nombre", type: "string", maxLength: 255, example: "Autobus Ejecutivo"),
                        new OA\Property(property: "marca", type: "string", maxLength: 255, example: "Mercedes-Benz"),
                        new OA\Property(property: "modelo", type: "string", maxLength: 255, example: "Sprinter"),
                        new OA\Property(property: "anio", type: "integer", minimum: 1900, maximum: 2100, example: 2025),
                        new OA\Property(property: "placas", type: "string", maxLength: 50, example: "ABC-123"),
                        new OA\Property(property: "capacidad", type: "integer", minimum: 1, example: 25),
                        new OA\Property(property: "precio_renta", type: "number", minimum: 0, example: 20000),
                        new OA\Property(property: "estado", type: "string", maxLength: 100, example: "Disponible"),
                        new OA\Property(property: "categoria_id", type: "integer", description: "ID de una categoria existente", example: 1),
                        new OA\Property(property: "servicios", type: "array", items: new OA\Items(type: "integer"), uniqueItems: true, example: [1, 2])
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Vehiculo actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Vehiculo no encontrado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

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
            'placas' => ['sometimes', 'required', 'string', 'max:50',
                         Rule::unique('vehiculos', 'placas')->ignore($vehiculo->id)],
            'capacidad' => 'sometimes|required|integer|min:1',
            'precio_renta' => 'sometimes|required|numeric|min:0',
            'estado' => 'sometimes|required|string|max:100',
            'categoria_id' => 'sometimes|required|integer|exists:categorias,id',
            'servicios' => 'sometimes|array',
            'servicios.*' => 'integer|distinct|exists:servicios,id',
        ]);

        $actualizarServicios = array_key_exists('servicios', $datos);
        $servicios = $datos['servicios'] ?? [];

        unset($datos['servicios']);

        DB::transaction(function () use ($vehiculo, $datos, $actualizarServicios, $servicios) {
            $vehiculo->update($datos);

            if ($actualizarServicios) {
                $vehiculo->servicios()->sync($servicios);
            }
        });

        $vehiculo->load(['categoria', 'servicios']);

        return (new VehiculoResource($vehiculo))
            ->response()->setStatusCode(Response::HTTP_OK);
    }


    // ELIMINAR VEHICULO

    #[OA\Delete(
        path: "/api/vehiculos/{vehiculo}",
        summary: "Eliminar un vehiculo",
        tags: ["Vehiculos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "vehiculo", description: "ID del vehiculo", in: "path", 
            required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Vehiculo eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Vehiculo no encontrado"),
            new OA\Response(response: 409, description: "El vehiculo tiene contratos asociados")
        ]
    )]

    public function destroy(Vehiculo $vehiculo)
    {
        // Permiso de Spatie
        $this->authorize('Eliminar vehiculos', Vehiculo::class);

        // Verificar VehiculoPolicy
        $this->authorize('delete', $vehiculo);

        // No eliminar vehiculos con contratos
        if (Contrato::where('vehiculo_id', $vehiculo->id)->exists()) {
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

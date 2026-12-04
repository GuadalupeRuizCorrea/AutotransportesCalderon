<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServicioResource;
use App\Models\Servicio;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class ServicioController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODOS LOS SERVICIOS

    #[OA\Get(
        path: "/api/servicios",
        summary: "Obtener todos los servicios",
        tags: ["Servicios"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Lista de servicios"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado")
        ]
    )]

    public function index()
    {
        $this->authorize('Ver servicios', Servicio::class);

        $servicios = Servicio::with('vehiculos')->get();

        return ServicioResource::collection($servicios);
    }


    // CREAR SERVICIO

    #[OA\Post(
        path: "/api/servicios",
        summary: "Crear un servicio",
        tags: ["Servicios"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    required: ["nombre"],
                    properties: [
                        new OA\Property(property: "nombre", type: "string", maxLength: 255, example: "Transporte empresarial"),
                        new OA\Property(property: "descripcion", type: "string", nullable: true, example: "Traslado de personal de empresas")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Servicio creado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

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
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }


    // CONSULTAR UN SERVICIO

    #[OA\Get(
        path: "/api/servicios/{servicio}",
        summary: "Obtener un servicio",
        tags: ["Servicios"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "servicio", description: "ID del servicio", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Servicio encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Servicio no encontrado")
        ]
    )]

    public function show(Servicio $servicio)
    {
        $this->authorize('Ver servicios', Servicio::class);

        $servicio->load('vehiculos');

        return new ServicioResource($servicio);
    }


    // ACTUALIZAR SERVICIO

    #[OA\Put(
        path: "/api/servicios/{servicio}",
        summary: "Actualizar un servicio",
        tags: ["Servicios"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "servicio", description: "ID del servicio", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "nombre", type: "string", maxLength: 255, example: "Transporte ejecutivo"),
                        new OA\Property(property: "descripcion", type: "string", nullable: true, example: "Traslado ejecutivo de personal")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Servicio actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Servicio no encontrado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    #[OA\Patch(
        path: "/api/servicios/{servicio}",
        summary: "Actualizar parcialmente un servicio",
        tags: ["Servicios"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "servicio", description: "ID del servicio", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "nombre", type: "string", maxLength: 255, example: "Transporte empresarial"),
                        new OA\Property(property: "descripcion", type: "string", nullable: true, example: "Descripcion actualizada")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Servicio actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Servicio no encontrado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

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
            ->response()->setStatusCode(Response::HTTP_OK);
    }


    // ELIMINAR SERVICIO

    #[OA\Delete(
        path: "/api/servicios/{servicio}",
        summary: "Eliminar un servicio",
        tags: ["Servicios"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "servicio", description: "ID del servicio", in: "path", 
            required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Servicio eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Servicio no encontrado")
        ]
    )]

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

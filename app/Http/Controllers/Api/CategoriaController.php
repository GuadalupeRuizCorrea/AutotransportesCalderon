<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class CategoriaController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODAS LAS CATEGORIAS

    #[OA\Get(
        path: "/api/categorias",
        summary: "Obtener todas las categorias",
        tags: ["Categorias"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Lista de categorias"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado")
        ]
    )]

    public function index()
    {
        $this->authorize('Ver categorias', Categoria::class);

        $categorias = Categoria::with('vehiculos')->get();

        return CategoriaResource::collection($categorias);
    }


    // CREAR CATEGORIA
    #[OA\Post(
        path: "/api/categorias",
        summary: "Crear una categoria",
        tags: ["Categorias"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    required: ["nombre"],
                    properties: [
                        new OA\Property(
                            property: "nombre",
                            type: "string",
                            maxLength: 255,
                            example: "Autobuses"
                        ),
                        new OA\Property(
                            property: "descripcion",
                            type: "string",
                            nullable: true,
                            example: "Vehiculos para transporte de pasajeros"
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Categoria creada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    public function store(Request $request)
    {
        $this->authorize('Crear categorias', Categoria::class);

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $categoria = Categoria::create($datos);

        $categoria->load('vehiculos');

        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }


    // CONSULTAR UNA CATEGORIA

    #[OA\Get(
        path: "/api/categorias/{categoria}",
        summary: "Obtener una categoria",
        tags: ["Categorias"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "categoria",
                description: "ID de la categoria",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Categoria encontrada"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Categoria no encontrada")
        ]
    )]

    public function show(Categoria $categoria)
    {
        $this->authorize('Ver categorias', Categoria::class);

        $categoria->load('vehiculos');

        return new CategoriaResource($categoria);
    }


    // ACTUALIZAR CATEGORIA
    #[OA\Put(
        path: "/api/categorias/{categoria}",
        summary: "Actualizar una categoria",
        tags: ["Categorias"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "categoria",
                description: "ID de la categoria",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "nombre",
                            type: "string",
                            maxLength: 255,
                            example: "Autobuses ejecutivos"
                        ),
                        new OA\Property(
                            property: "descripcion",
                            type: "string",
                            nullable: true,
                            example: "Transporte ejecutivo de pasajeros"
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Categoria actualizada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Categoria no encontrada"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    #[OA\Patch(
        path: "/api/categorias/{categoria}",
        summary: "Actualizar parcialmente una categoria",
        tags: ["Categorias"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "categoria",
                description: "ID de la categoria",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "nombre",
                            type: "string",
                            maxLength: 255,
                            example: "Autobuses ejecutivos"
                        ),
                        new OA\Property(
                            property: "descripcion",
                            type: "string",
                            nullable: true,
                            example: "Descripcion actualizada"
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Categoria actualizada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Categoria no encontrada"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    public function update(Request $request, Categoria $categoria)
    {
        // Permiso de Spatie
        $this->authorize('Editar categorias', Categoria::class);

        // Verificar CategoriaPolicy
        $this->authorize('update', $categoria);

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
        ]);

        $categoria->update($datos);

        $categoria->load('vehiculos');

        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }


    // ELIMINAR CATEGORIA

    #[OA\Delete(
        path: "/api/categorias/{categoria}",
        summary: "Eliminar una categoria",
        tags: ["Categorias"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "categoria",
                description: "ID de la categoria",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Categoria eliminada correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Categoria no encontrada"),
            new OA\Response(response: 409, description: "La categoria tiene vehiculos asociados")
        ]
    )]

    public function destroy(Categoria $categoria)
    {
        // Permiso de Spatie
        $this->authorize('Eliminar categorias', Categoria::class);

        // Verificar CategoriaPolicy
        $this->authorize('delete', $categoria);

        // Evitar eliminar categorias con vehiculos
        if ($categoria->vehiculos()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar la categoria porque tiene vehiculos asociados.',
            ], Response::HTTP_CONFLICT);
        }

        $categoria->delete();

        return response()->noContent();
    }
}

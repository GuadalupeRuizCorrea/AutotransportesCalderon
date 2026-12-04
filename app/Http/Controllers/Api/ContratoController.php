<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContratoResource;
use App\Models\Contrato;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

class ContratoController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODOS LOS CONTRATOS

    #[OA\Get(
        path: "/api/contratos",
        summary: "Obtener todos los contratos",
        tags: ["Contratos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Lista de contratos"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado")
        ]
    )]

    public function index()
    {
        $this->authorize('Ver contratos', Contrato::class);

        $contratos = Contrato::with(['vehiculo', 'usuario'])->orderByDesc('id')->get();

        return ContratoResource::collection($contratos);
    }


    // CREAR CONTRATO

    #[OA\Post(
        path: "/api/contratos",
        summary: "Crear un contrato",
        tags: ["Contratos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    required: ["nombre_empresa", "tipo_renta", "vehiculo_id",
                               "fecha_inicio", "fecha_fin", "monto", "estado"],
                    properties: [
                        new OA\Property(property: "nombre_empresa", type: "string", maxLength: 255, example: "Empresa Calderon"),
                        new OA\Property(property: "tipo_renta", type: "string", enum: ["Mensual", "Por trabajo"], example: "Mensual"),
                        new OA\Property(property: "vehiculo_id", type: "integer", description: "ID de un vehiculo existente", example: 1),
                        new OA\Property(property: "fecha_inicio", type: "string", format: "date", example: "2027-01-10"),
                        new OA\Property(property: "fecha_fin", type: "string", format: "date", description: "Igual o posterior a la fecha inicial", example: "2027-02-10"),
                        new OA\Property(property: "monto", type: "number", minimum: 0, example: 25000),
                        new OA\Property(property: "estado", type: "string", enum: ["Pendiente", "Activa", "Finalizada", "Cancelada"], example: "Pendiente")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Contrato creado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    public function store(Request $request)
    {
        $this->authorize('Crear contratos', Contrato::class);

        $datos = $request->validate([
            'nombre_empresa' => 'required|string|max:255',
            'tipo_renta' => ['required', Rule::in(['Mensual', 'Por trabajo'])],
            'vehiculo_id' => 'required|integer|exists:vehiculos,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'monto' => 'required|numeric|min:0',
            'estado' => ['required', Rule::in(['Pendiente', 'Activa', 'Finalizada', 'Cancelada'])],
        ]);

        // Crear contrato con los datos validados
        $contrato = new Contrato($datos);

        // Identificar al usuario que crea el contrato
        $contrato->usuario_id = $request->user()->id;
        $contrato->save();

        $contrato->load(['vehiculo', 'usuario']);

        return (new ContratoResource($contrato))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }


    // CONSULTAR UN CONTRATO

    #[OA\Get(
        path: "/api/contratos/{contrato}",
        summary: "Obtener un contrato",
        tags: ["Contratos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "contrato", description: "ID del contrato", in: "path", 
            required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Contrato encontrado"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado"),
            new OA\Response(response: 404, description: "Contrato no encontrado")
        ]
    )]

    public function show(Contrato $contrato)
    {
        $this->authorize('Ver contratos', Contrato::class);

        $contrato->load(['vehiculo', 'usuario']);

        return new ContratoResource($contrato);
    }


    // ACTUALIZAR CONTRATO

    #[OA\Put(
        path: "/api/contratos/{contrato}",
        summary: "Actualizar un contrato",
        tags: ["Contratos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "contrato", description: "ID del contrato", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "nombre_empresa", type: "string", maxLength: 255, example: "Empresa Calderon Actualizada"),
                        new OA\Property(property: "tipo_renta", type: "string", enum: ["Mensual", "Por trabajo"], example: "Mensual"),
                        new OA\Property(property: "vehiculo_id", type: "integer", description: "ID de un vehiculo existente", example: 1),
                        new OA\Property(property: "fecha_inicio", type: "string", format: "date", example: "2027-01-10"),
                        new OA\Property(property: "fecha_fin", type: "string", format: "date", description: "Igual o posterior a la fecha inicial", example: "2027-02-10"),
                        new OA\Property(property: "monto", type: "number", minimum: 0, example: 30000),
                        new OA\Property(property: "estado", type: "string", enum: ["Pendiente", "Activa", "Finalizada", "Cancelada"], example: "Activa")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Contrato actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado o contrato ajeno"),
            new OA\Response(response: 404, description: "Contrato no encontrado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    #[OA\Patch(
        path: "/api/contratos/{contrato}",
        summary: "Actualizar parcialmente un contrato",
        tags: ["Contratos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "contrato", description: "ID del contrato", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "nombre_empresa", type: "string", maxLength: 255, example: "Empresa Calderon"),
                        new OA\Property(property: "tipo_renta", type: "string", enum: ["Mensual", "Por trabajo"], example: "Mensual"),
                        new OA\Property(property: "vehiculo_id", type: "integer", description: "ID de un vehiculo existente", example: 1),
                        new OA\Property(property: "fecha_inicio", type: "string", format: "date", example: "2027-01-10"),
                        new OA\Property(property: "fecha_fin", type: "string", format: "date", description: "Igual o posterior a la fecha inicial", example: "2027-02-10"),
                        new OA\Property(property: "monto", type: "number", minimum: 0, example: 35000),
                        new OA\Property(property: "estado", type: "string", enum: ["Pendiente", "Activa", "Finalizada", "Cancelada"], example: "Activa")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Contrato actualizado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado o contrato ajeno"),
            new OA\Response(response: 404, description: "Contrato no encontrado"),
            new OA\Response(response: 422, description: "Error de validacion")
        ]
    )]

    public function update(Request $request, Contrato $contrato)
    {
        // Permiso de Spatie
        $this->authorize('Editar contratos', Contrato::class);

        // Verificar ContratoPolicy
        $this->authorize('update', $contrato);

        $datos = $request->validate([
            'nombre_empresa' => 'sometimes|required|string|max:255',
            'tipo_renta' => ['sometimes', 'required', Rule::in(['Mensual', 'Por trabajo'])],
            'vehiculo_id' => 'sometimes|required|integer|exists:vehiculos,id',
            'fecha_inicio' => 'sometimes|required|date',
            'fecha_fin' => 'sometimes|required|date',
            'monto' => 'sometimes|required|numeric|min:0',
            'estado' => ['sometimes', 'required', Rule::in(['Pendiente', 'Activa', 'Finalizada', 'Cancelada'])],
        ]);

        // Comprobar las fechas, incluso en cambios parciales
        $inicio = $datos['fecha_inicio'] ?? $contrato->fecha_inicio;
        $fin = $datos['fecha_fin'] ?? $contrato->fecha_fin;

        if ($inicio && $fin && Carbon::parse($fin)->lt(Carbon::parse($inicio))) {
            throw ValidationException::withMessages([
                'fecha_fin' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
            ]);
        }

        $contrato->update($datos);
        $contrato->load(['vehiculo', 'usuario']);

        return (new ContratoResource($contrato))
            ->response()->setStatusCode(Response::HTTP_OK);
    }


    // ELIMINAR CONTRATO

    #[OA\Delete(
        path: "/api/contratos/{contrato}",
        summary: "Eliminar un contrato",
        tags: ["Contratos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "contrato", description: "ID del contrato", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Contrato eliminado correctamente"),
            new OA\Response(response: 401, description: "No autenticado"),
            new OA\Response(response: 403, description: "Acceso no autorizado o contrato ajeno"),
            new OA\Response(response: 404, description: "Contrato no encontrado")
        ]
    )]

    public function destroy(Contrato $contrato)
    {
        // Permiso de Spatie
        $this->authorize('Eliminar contratos', Contrato::class);

        // Verificar ContratoPolicy
        $this->authorize('delete', $contrato);

        $contrato->delete();

        return response()->json([
            'mensaje' => 'Contrato eliminado correctamente.',
        ], Response::HTTP_OK);
    }
}

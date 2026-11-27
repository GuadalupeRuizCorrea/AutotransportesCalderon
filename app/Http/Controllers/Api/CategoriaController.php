<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoriaResource;
use App\Models\Categoria;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;

class CategoriaController extends Controller
{
    use AuthorizesRequests;


    // CONSULTAR TODAS LAS CATEGORIAS
    public function index()
    {
        $this->authorize('Ver categorias', Categoria::class);

        $categorias = Categoria::with('vehiculos')->get();

        return CategoriaResource::collection($categorias);
    }


    // CREAR CATEGORIA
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
    public function show(Categoria $categoria)
    {
        $this->authorize('Ver categorias', Categoria::class);

        $categoria->load('vehiculos');

        return new CategoriaResource($categoria);
    }


    // ACTUALIZAR CATEGORIA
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

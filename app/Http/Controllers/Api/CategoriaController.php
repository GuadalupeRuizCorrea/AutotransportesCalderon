<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Http\Resources\CategoriaCollection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Symfony\Component\HttpFoundation\Response;

class CategoriaController extends Controller
{
    use AuthorizesRequests;

    // Consultar todas las categorias
    public function index()
    {
        $this->authorize('Ver categorias', Categoria::class);

        $categorias = Categoria::with('vehiculos')->get();

        return new CategoriaCollection($categorias);
    }

    // Consultar una categoria
    public function show(Categoria $categoria)
    {
        $this->authorize('Ver categorias', Categoria::class);

        $categoria->load('vehiculos');

        return new CategoriaResource($categoria);
    }

    // Crear categoria
    public function store(StoreCategoriaRequest $request)
    {
        $this->authorize('Crear categorias', Categoria::class);

        $categoria = Categoria::create(
            $request->validated()
        );

        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    // Actualizar categoria
    public function update(
        UpdateCategoriaRequest $request,
        Categoria $categoria
    ) {
        $this->authorize('Editar categorias', Categoria::class);

        $categoria->update($request->validated());

        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    // Eliminar categoria
    public function destroy(Categoria $categoria)
    {
        $this->authorize('Eliminar categorias', Categoria::class);

        if ($categoria->vehiculos()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar la categoria porque tiene vehiculos relacionados.'
            ], Response::HTTP_CONFLICT);
        }

        $categoria->delete();

        return response()->json(
            null,
            Response::HTTP_NO_CONTENT
        );
    }
}
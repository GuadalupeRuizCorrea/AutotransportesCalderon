<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Http\Resources\CategoriaResource;
use App\Http\Resources\CategoriaCollection;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::with('vehiculos')->get();

        return new CategoriaCollection($categorias);
    }

    public function store(StoreCategoriaRequest $request)
    {
        $categoria = Categoria::create($request->validated());

        return (new CategoriaResource($categoria))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Categoria $categoria)
    {
        $categoria->load('vehiculos');

        return new CategoriaResource($categoria);
    }

    public function update(
        UpdateCategoriaRequest $request,
        Categoria $categoria
    ) {
        $categoria->update($request->validated());

        return new CategoriaResource($categoria);
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->vehiculos()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar la categoría porque tiene vehículos relacionados.'
            ], 409);
        }

        $categoria->delete();

        return response()->noContent();
    }
}
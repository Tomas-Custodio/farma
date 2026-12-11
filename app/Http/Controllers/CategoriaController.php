<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Resources\CategoriaResource;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('produtos')->get();

        return CategoriaResource::collection($categorias);
    }

    public function show(int $id)
    {
        $categoria = Categoria::withCount('produtos')->find($id);

        if (!$categoria) {
            return response()->json([
                'msg' => 'Categoria solicitada não encontrada'
            ], 404);
        }

        return new CategoriaResource($categoria);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255|unique:categorias,nome'
        ]);

        $categoria = Categoria::create($dados);

        return response()->json([
            'msg' => 'Categoria criada com sucesso',
            'categoria' => new CategoriaResource($categoria)
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $categoria = Categoria::find($id);

        if (!$categoria) {
            return response()->json([
                'msg' => 'Categoria não encontrada'
            ], 404);
        }

        $dados = $request->validate([
            'nome' => 'required|string|max:255|unique:categorias,nome,' . $id
        ]);

        $categoria->update($dados);

        return response()->json([
            'msg' => 'Categoria actualizada com sucesso',
            'categoria' => new CategoriaResource($categoria)
        ]);
    }

    public function destroy(int $id)
    {
        $categoria = Categoria::find($id);

        if (!$categoria) {
            
            return response()->json([
                'msg' => 'Categoria não encontrada'
            ], 404);
        }

        if ($categoria->produtos()->exists()) {

            return response()->json([
                'msg' => 'Não é possível apagar uma categoria que possui produtos'
            ], 422);
        }

        $categoria->delete();

        return response()->json([
            'msg' => 'Categoria apagada com sucesso'
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Encomenda;
use App\Models\EncomendaItem;
use Illuminate\Http\Request;

class EncomendaController extends Controller
{
    // lista as encomendas do usuário logado
    public function index(Request $request)
    {
        $encomendas = Encomenda::where('user_id', $request->user()->id)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json(['encomendas' => $encomendas]);
    }

    // cria uma encomenda para o usuário logado
    public function store(Request $request)
    {
        $dados = $request->validate([
            'status' => 'required|string|max:255',
            'data' => 'required|date',
        ]);

        $dados['user_id'] = $request->user()->id;

        $encomenda = Encomenda::create($dados);

        return response()->json(['encomenda' => $encomenda], 201);
    }

    // mostra uma encomenda (só o dono)
    public function show(Request $request, Encomenda $encomenda)
    {
        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        return response()->json(['encomenda' => $encomenda]);
    }

    // actualiza (só o dono)
    public function update(Request $request, Encomenda $encomenda)
    {
        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $dados = $request->validate([
            'status' => 'sometimes|required|string|max:255',
            'estado' => 'sometimes|required|string|max:255',
            'data' => 'sometimes|required|date',
        ]);

        $encomenda->update($dados);

        return response()->json(['encomenda' => $encomenda]);
    }

    // apaga (só o dono), primeiro apaga os itens dela
    public function destroy(Request $request, Encomenda $encomenda)
    {
        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        EncomendaItem::where('encomenda_id', $encomenda->id)->delete();

        $encomenda->delete();

        return response()->json(['message' => 'Encomenda apagada']);
    }
}
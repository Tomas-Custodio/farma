<?php

namespace App\Http\Controllers;

use App\Models\Venda;
use Illuminate\Http\Request;

class VendaController extends Controller
{
    // lista as vendas do usuário logado
    public function index(Request $request)
    {
        $vendas = Venda::where('user_id', $request->user()->id)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json(['vendas' => $vendas]);
    }

    // cria uma venda para o usuário logado
    public function store(Request $request)
    {
        $dados = $request->validate([
            'data' => 'nullable|date',
        ]);

        // se não mandarem data, usa agora
        if (!$request->data) {
            $dados['data'] = now();
        }

        $dados['user_id'] = $request->user()->id;

        $venda = Venda::create($dados);

        return response()->json(['venda' => $venda], 201);
    }

    // mostra uma venda com os itens (só o dono)
    public function show(Request $request, Venda $venda)
    {
        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $venda->load('itens');

        return response()->json(['venda' => $venda]);
    }

    // actualiza (só o dono)
    public function update(Request $request, Venda $venda)
    {
        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $dados = $request->validate([
            'data' => 'sometimes|required|date',
            'estado' => 'sometimes|required|string|max:255',
        ]);

        $venda->update($dados);

        return response()->json(['venda' => $venda]);
    }

    // apaga (só o dono), primeiro apaga os itens
    public function destroy(Request $request, Venda $venda)
    {
        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $venda->itens()->delete();

        $venda->delete();

        return response()->json(['message' => 'Venda apagada']);
    }
}
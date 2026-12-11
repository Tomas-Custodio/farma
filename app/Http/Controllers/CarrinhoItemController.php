<?php

namespace App\Http\Controllers;

use App\Models\CarrinhoItem;
use App\Models\Produto;
use Illuminate\Http\Request;

class CarrinhoItemController extends Controller
{
    /**
     * Listar os produtos do carrinho.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['msg' => 'Utilizador não autenticado!'], 401);
        }

        $carrinho = $user->carrinho()->first();

        if (! $carrinho) {
            return response()->json(['msg' => []]);
        }

        $itens = $carrinho->itens;

        return response()->json(['msg' => $itens]);
    }

    /**
     * Adicionar produto ao carrinho.
     */
    public function add(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['msg' => 'Utilizador não autenticado!'], 401);
        }

        $dados = $request->validate([
            'produto_id' => 'required|integer|exists:produtos,id',
        ]);

        $produto = Produto::where('id', $dados['produto_id'])->firstOrFail();
        $carrinho = $user->carrinho()->first();

        if (! $carrinho) {
            $carrinho = $user->carrinho()->create();
        }

        $item = $carrinho->itens()
            ->where('produto_id', $produto->id)
            ->first();

        if ($item) {
            $item->quantidade += 1;
            $item->save();

        } else {
            $item = $carrinho->itens()->create([
                'produto_id' => $produto->id,
                'produto_nome' => $produto->nome,
                'produto_preco' => $produto->preco_venda,
                'quantidade' => 1,
            ]);
        }

        return response()->json([
            'msg' => 'Produto adicionado ao carrinho!',
            'item' => $item,
        ]);
    }

    /**
     * Aumentar quantidade.
     */
    public function aumentar(Request $request, CarrinhoItem $carrinhoItem)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['msg' => 'Utilizador não autenticado!'], 401);
        }

        $carrinho = $user->carrinho()->first();

        if (! $carrinho || $carrinhoItem->carrinho_id != $carrinho->id) {
            return response()->json(['msg' => 'Item não encontrado!'], 404);
        }

        $carrinhoItem->quantidade += 1;
        $carrinhoItem->save();

        return response()->json([
            'msg' => 'Quantidade aumentada!',
            'item' => $carrinhoItem,
        ]);
    }

    /**
     * Diminuir quantidade.
     */
    public function diminuir(Request $request, CarrinhoItem $carrinhoItem)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['msg' => 'Utilizador não autenticado!'], 401);
        }

        $carrinho = $user->carrinho()->first();

        if (! $carrinho || $carrinhoItem->carrinho_id != $carrinho->id) {

            return response()->json(['msg' => 'Item não encontrado!'], 404);
        }

        if ($carrinhoItem->quantidade > 1) {

            $carrinhoItem->quantidade -= 1;
            $carrinhoItem->save();

        } else {

            $carrinhoItem->delete();

        }

        return response()->json([
            'msg' => 'Quantidade atualizada!',
        ]);
    }

    /**
     * Remover produto do carrinho.
     */
    public function delete(Request $request, CarrinhoItem $carrinhoItem)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['msg' => 'Utilizador não autenticado!'], 401);
        }

        $carrinho = $user->carrinho()->first();

        if (! $carrinho || $carrinhoItem->carrinho_id != $carrinho->id) {
            return response()->json(['msg' => 'Item não encontrado!'], 404);
        }

        $carrinhoItem->delete();

        return response()->json([
            'msg' => 'Produto removido do carrinho!',
        ]);
    }
}

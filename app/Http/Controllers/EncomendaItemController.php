<?php

namespace App\Http\Controllers;

use App\Models\Encomenda;
use App\Models\EncomendaItem;
use App\Models\Produto;
use Illuminate\Http\Request;

class EncomendaItemController extends Controller
{
    // lista os itens de uma encomenda
    public function index(Request $request, Encomenda $encomenda)
    {
        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $itens = EncomendaItem::where('encomenda_id', $encomenda->id)->get();

        return response()->json(['itens' => $itens]);
    }

    // adiciona um produto na encomenda
    public function store(Request $request, Encomenda $encomenda)
    {
        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $dados = $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'quantidade' => 'required|integer|min:1',
        ]);

        $produto = Produto::find($dados['produto_id']);

        // o preço vem do produto, não do request
        $item = EncomendaItem::create([

            'encomenda_id' => $encomenda->id,
            'produto_id' => $produto->id,
            'quantidade' => $dados['quantidade'],
            'preco' => $produto->preco,
            
        ]);

        return response()->json(['item' => $item], 201);
    }

    // mostra um item
    public function show(Request $request, EncomendaItem $encomendaItem)
    {
        $encomenda = Encomenda::find($encomendaItem->encomenda_id);

        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        return response()->json(['item' => $encomendaItem]);
    }

    // muda a quantidade
    public function update(Request $request, EncomendaItem $encomendaItem)
    {
        $encomenda = Encomenda::find($encomendaItem->encomenda_id);

        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $dados = $request->validate([
            'quantidade' => 'required|integer|min:1',
        ]);

        $encomendaItem->update($dados);

        return response()->json(['item' => $encomendaItem]);
    }

    // apaga um item
    public function destroy(Request $request, EncomendaItem $encomendaItem)
    {
        $encomenda = Encomenda::find($encomendaItem->encomenda_id);

        if ($encomenda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $encomendaItem->delete();

        return response()->json(['message' => 'Item apagado']);
    }
}
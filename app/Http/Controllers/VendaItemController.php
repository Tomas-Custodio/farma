<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Venda;
use App\Models\VendaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendaItemController extends Controller
{
    // lista os itens de uma venda

    public function index(Request $request, Venda $venda)
    {
        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $itens = VendaItem::where('venda_id', $venda->id)->get();

        return response()->json(['itens' => $itens]);
    }

    // adiciona um lote na venda e tira as caixas do stock

    public function store(Request $request, Venda $venda)
    {
        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $dados = $request->validate([
            'lote_id' => 'required|exists:lotes,id',
            'quantidade' => 'required|integer|min:1',
            'preco' => 'required|numeric|min:0',
        ]);

        $lote = Lote::find($dados['lote_id']);

        if ($dados['quantidade'] > $lote->quantidade) {
            return response()->json(['message' => 'Stock insuficiente neste lote'], 422);
        }

        // as duas coisas acontecem juntas, ou nenhuma

        $item = DB::transaction(function () use ($venda, $lote, $dados) {

            $item = VendaItem::create([
                
                'venda_id' => $venda->id,
                'lote_id' => $lote->id,
                'quantidade' => $dados['quantidade'],
                'preco' => $dados['preco'],
            ]);

            $lote->quantidade = $lote->quantidade - $dados['quantidade'];
            $lote->save();

            return $item;
        });

        return response()->json(['item' => $item], 201);
    }

    // mostra um item
    public function show(Request $request, VendaItem $vendaItem)
    {
        $venda = Venda::find($vendaItem->venda_id);

        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        return response()->json(['item' => $vendaItem]);
    }

    // muda a quantidade e acerta o stock
    public function update(Request $request, VendaItem $vendaItem)
    {
        $venda = Venda::find($vendaItem->venda_id);

        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $dados = $request->validate([
            'quantidade' => 'required|integer|min:1',
        ]);

        $lote = Lote::find($vendaItem->lote_id);

        // quanto a mais (ou a menos) está a pedir agora
        $diferenca = $dados['quantidade'] - $vendaItem->quantidade;

        if ($diferenca > $lote->quantidade) {
            return response()->json(['message' => 'Stock insuficiente neste lote'], 422);
        }

        DB::transaction(function () use ($vendaItem, $lote, $dados, $diferenca) {
            $vendaItem->quantidade = $dados['quantidade'];
            $vendaItem->save();

            $lote->quantidade = $lote->quantidade - $diferenca;
            $lote->save();
        });

        return response()->json(['item' => $vendaItem]);
    }

    // apaga o item e devolve as caixas ao lote
    public function destroy(Request $request, VendaItem $vendaItem)
    {
        $venda = Venda::find($vendaItem->venda_id);

        if ($venda->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $lote = Lote::find($vendaItem->lote_id);

        DB::transaction(function () use ($vendaItem, $lote) {
            $lote->quantidade = $lote->quantidade + $vendaItem->quantidade;
            $lote->save();

            $vendaItem->delete();
        });

        return response()->json(['message' => 'Item apagado']);
    }
}
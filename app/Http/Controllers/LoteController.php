<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\VendaItem;
use Illuminate\Http\Request;

class LoteController extends Controller
{
    // lista os lotes, o que vence primeiro aparece primeiro
    // se vier ?produto_id=1, mostra só os lotes desse produto

    public function index() {

        $lotes = Lote::orderBy('data_validade')->get();

            return response()->json(['lotes' => $lotes]);

    }

    // cria um lote novo

    public function store(Request $request)
    {
        $dados = $request->validate([

            'produto_id' => 'required|exists:produtos,id',
            'numero_lote' => 'required|string|max:255',
            'data_fabrico' => 'required|date',
            'data_validade' => 'required|date|after:data_fabrico',
            'quantidade_inicial' => 'required|integer|min:1',
        ]);

        // o mesmo produto não pode ter dois lotes com o mesmo número

        $existe = Lote::where('produto_id', $dados['produto_id'])
            ->where('numero_lote', $dados['numero_lote'])
            ->first();

        if ($existe) {
            return response()->json(['message' => 'Este produto 
                já tem um lote com esse número'], 422);
        }

        // o stock actual começa igual ao inicial

        $dados['quantidade_atual'] = $dados['quantidade_inicial'];

        $lote = Lote::create($dados);

        return response()->json(['lote' => $lote], 201);
    }

    // mostra um lote

    public function show(Lote $lote) {

        return response()->json(['lote' => $lote]);
    }

    // actualiza os dados do lote (o stock não se mexe aqui)
    public function update(Request $request, Lote $lote) {

        $dados = $request->validate([
            'numero_lote' => 'sometimes|required|string|max:255',
            'data_fabrico' => 'sometimes|required|date',
            'data_validade' => 'sometimes|required|date',
        ]);

        // se mudou o número, confere que não bate com outro lote do mesmo produto

        if ($request->numero_lote) {
            $existe = Lote::where('produto_id', $lote->produto_id)
                ->where('numero_lote', $request->numero_lote)
                ->where('id', '!=', $lote->id)
                ->first();

            if ($existe) {
                return response()->json(['message' => 'Este produto já tem um lote com esse número'], 422);
            }
        }

        $lote->update($dados);

        return response()->json(['lote' => $lote]);
    }

    // apaga o lote, mas só se nunca foi vendido

    public function destroy(Lote $lote) {

        $vendido = VendaItem::where('lote_id', $lote->id)->count();

        if ($vendido > 0) {
            return response()->json(['message' => 'Este lote já tem vendas, não pode ser apagado'], 422);
        }

        $lote->delete();
        return response()->json(['message' => 'Lote apagado']);
    }

}
<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    // lista todas as empresas
    public function index()
    {
        $empresas = Empresa::all();

        return response()->json(['empresas' => $empresas]);
    }

    // lista só as empresas do usuário logado
    public function minhas(Request $request)
    {
        $empresas = Empresa::where('user_id', $request->user()->id)->get();

        return response()->json(['empresas' => $empresas]);
    }

    // cria uma empresa para o usuário logado
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $dados['user_id'] = $request->user()->id;

        $empresa = Empresa::create($dados);

        return response()->json(['empresa' => $empresa], 201);
    }

    // mostra uma empresa
    public function show(Empresa $empresa)
    {
        return response()->json(['empresa' => $empresa]);
    }

    // actualiza (só o dono pode)
    public function update(Request $request, Empresa $empresa)
    {
        if ($empresa->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $empresa->update($dados);

        return response()->json(['empresa' => $empresa]);
    }

    // apaga (só o dono pode)
    public function destroy(Request $request, Empresa $empresa)
    {
        if ($empresa->user_id != $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $empresa->delete();

        return response()->json(['message' => 'Empresa apagada']);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Movimentacao;
use Illuminate\Http\Request;

class MovimentacaoController extends Controller
{
    public function index()
    {
        $movimentacoes = Movimentacao::with('produto')
            ->orderBy('data_movimentacao', 'desc')
            ->get();

        return view('movimentacoes.index', compact('movimentacoes'));
    }

    public function create()
    {
        $produtos = Produto::all();

        return view('movimentacoes.create', compact('produtos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'tipo' => 'required',
            'quantidade' => 'required|integer|min:1',
            'data_movimentacao' => 'required|date',
        ]);

        $produto = Produto::findOrFail($request->produto_id);

        if ($request->tipo == 'Entrada') {
            $produto->estoque += $request->quantidade;
        }

        if ($request->tipo == 'Saída') {
            if ($produto->estoque < $request->quantidade) {
                return redirect()->back()->withErrors([
                    'quantidade' => 'Estoque insuficiente para realizar a saída.'
                ]);
            }

            $produto->estoque -= $request->quantidade;
        }

        $produto->save();

        Movimentacao::create([
            'produto_id' => $request->produto_id,
            'tipo' => $request->tipo,
            'quantidade' => $request->quantidade,
            'data_movimentacao' => $request->data_movimentacao,
        ]);

        return redirect()->route('movimentacoes.index')->with('msg', 'Movimentação registrada com sucesso!');
    }

    public function edit(Movimentacao $movimentacao)
    {
        $produtos = Produto::all();

        return view('movimentacoes.edit', compact('movimentacao', 'produtos'));
    }

    public function update(Request $request, Movimentacao $movimentacao)
    {
        $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'tipo' => 'required',
            'quantidade' => 'required|integer|min:1',
            'data_movimentacao' => 'required|date',
        ]);

        // Primeiro desfaz a movimentação antiga no produto antigo
        $produtoAntigo = Produto::findOrFail($movimentacao->produto_id);

        if ($movimentacao->tipo == 'Entrada') {
            $produtoAntigo->estoque -= $movimentacao->quantidade;
        }

        if ($movimentacao->tipo == 'Saída') {
            $produtoAntigo->estoque += $movimentacao->quantidade;
        }

        $produtoAntigo->save();

        // Depois aplica a nova movimentação no produto novo
        $produtoNovo = Produto::findOrFail($request->produto_id);

        if ($request->tipo == 'Entrada') {
            $produtoNovo->estoque += $request->quantidade;
        }

        if ($request->tipo == 'Saída') {
            if ($produtoNovo->estoque < $request->quantidade) {
                return redirect()->back()->withErrors([
                    'quantidade' => 'Estoque insuficiente para realizar a saída.'
                ]);
            }

            $produtoNovo->estoque -= $request->quantidade;
        }

        $produtoNovo->save();

        $movimentacao->update([
            'produto_id' => $request->produto_id,
            'tipo' => $request->tipo,
            'quantidade' => $request->quantidade,
            'data_movimentacao' => $request->data_movimentacao,
        ]);

        return redirect()->route('movimentacoes.index')->with('msg', 'Movimentação atualizada com sucesso!');
    }

    public function destroy(Movimentacao $movimentacao)
    {
        $produto = Produto::findOrFail($movimentacao->produto_id);

        // Ao excluir uma movimentação, desfaz o efeito dela no estoque
        if ($movimentacao->tipo == 'Entrada') {
            $produto->estoque -= $movimentacao->quantidade;
        }

        if ($movimentacao->tipo == 'Saída') {
            $produto->estoque += $movimentacao->quantidade;
        }

        $produto->save();

        $movimentacao->delete();

        return redirect()->route('movimentacoes.index')->with('msg', 'Movimentação excluída com sucesso!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Venda;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\ItemVenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendasController extends Controller
{
    public function index()
    {
        $vendas = Venda::with(['cliente', 'itens.produto'])->get();
        $clientes = Cliente::all();
        $produtos = Produto::all();

        return view('vendas.vendas', compact('vendas', 'clientes', 'produtos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'data_venda' => 'required|date',
            'status' => 'required|string|max:100',
            'observacao' => 'nullable|string',

            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $valorTotal = 0;

            $venda = Venda::create([
                'cliente_id' => $request->cliente_id,
                'data_venda' => $request->data_venda,
                'status' => $request->status,
                'observacao' => $request->observacao,
                'valor_total' => 0,
            ]);

           foreach ($request->itens as $item) {
    $produto = Produto::findOrFail($item['produto_id']);
    $quantidade = (int) $item['quantidade'];

    if ($produto->estoque < $quantidade) {
        throw new \Exception("Estoque insuficiente para o produto: {$produto->nome}");
    }

    $precoUnitario = $produto->preco;
    $subtotal = $quantidade * $precoUnitario;

    ItemVenda::create([
        'venda_id' => $venda->id,
        'produto_id' => $produto->id,
        'quantidade' => $quantidade,
        'preco_unitario' => $precoUnitario,
        'subtotal' => $subtotal,
    ]);

    $valorTotal += $subtotal;

    $produto->estoque = $produto->estoque - $quantidade;
    $produto->save();
}

            $venda->update([
                'valor_total' => $valorTotal
            ]);

            DB::commit();

            return redirect('/vendas')->with('success', 'Venda cadastrada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect('/vendas')
                ->with('error', 'Erro ao cadastrar venda: ' . $e->getMessage());
        }
    }

    public function destroy(Venda $venda)
{
    \Illuminate\Support\Facades\DB::beginTransaction();

    try {
        $venda->load('itens.produto');

        foreach ($venda->itens as $item) {
            if ($item->produto) {
                $item->produto->estoque += $item->quantidade;
                $item->produto->save();
            }
        }

        $venda->delete();

        \Illuminate\Support\Facades\DB::commit();

        return redirect('/vendas')->with('success', 'Venda excluída com sucesso!');
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\DB::rollBack();

        return redirect('/vendas')->with('error', 'Erro ao excluir venda: ' . $e->getMessage());
    }
}
}

<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function clientes()
    {
        $clientes = Cliente::all();
        return view('clientes.clientes', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'       => 'required|string|max:255',
            'tipo_pessoa'=> 'required|in:F,J',
            'cpf_cnpj'   => 'nullable|string|max:18',
            'email'      => 'required|email|unique:clientes,email|max:255',
            'telefone'   => 'nullable|string|max:20',
            'telefone2'  => 'nullable|string|max:20',
            'cep'        => 'nullable|string|max:9',
            'logradouro' => 'nullable|string|max:255',
            'numero'     => 'nullable|string|max:10',
            'complemento'=> 'nullable|string|max:100',
            'bairro'     => 'nullable|string|max:100',
            'cidade'     => 'nullable|string|max:100',
            'estado'     => 'nullable|string|size:2',
            'observacao' => 'nullable|string',
        ]);

        Cliente::create($request->all());
        return redirect('/clientes')->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load(['vendas.itens.produto']);

        $totalGasto    = $cliente->vendas->sum('valor_total');
        $totalVendas   = $cliente->vendas->count();
        $ultimaVenda   = $cliente->vendas->sortByDesc('data_venda')->first();

        return view('clientes.show', compact('cliente', 'totalGasto', 'totalVendas', 'ultimaVenda'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nome'       => 'required|string|max:255',
            'tipo_pessoa'=> 'required|in:F,J',
            'cpf_cnpj'   => 'nullable|string|max:18',
            'email'      => 'required|email|unique:clientes,email,' . $cliente->id . '|max:255',
            'telefone'   => 'nullable|string|max:20',
            'telefone2'  => 'nullable|string|max:20',
            'cep'        => 'nullable|string|max:9',
            'logradouro' => 'nullable|string|max:255',
            'numero'     => 'nullable|string|max:10',
            'complemento'=> 'nullable|string|max:100',
            'bairro'     => 'nullable|string|max:100',
            'cidade'     => 'nullable|string|max:100',
            'estado'     => 'nullable|string|size:2',
            'observacao' => 'nullable|string',
        ]);

        $cliente->update($request->all());
        return redirect('/clientes')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect('/clientes')->with('success', 'Cliente excluído com sucesso!');
    }
}

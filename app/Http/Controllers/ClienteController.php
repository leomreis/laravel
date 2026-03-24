<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function clientes(Request $request)
    {
        $busca = trim((string) $request->get('busca', ''));
        $tipo = $request->get('tipo', '');
        $cidade = trim((string) $request->get('cidade', ''));
        $ordenar = $request->get('ordenar', 'recentes');

        $query = Cliente::query()->withCount('vendas');

        if ($busca !== '') {
            $query->where(function ($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")
                    ->orWhere('email', 'like', "%{$busca}%")
                    ->orWhere('cpf_cnpj', 'like', "%{$busca}%")
                    ->orWhere('telefone', 'like', "%{$busca}%")
                    ->orWhere('telefone2', 'like', "%{$busca}%");
            });
        }

        if (in_array($tipo, ['F', 'J'])) {
            $query->where('tipo_pessoa', $tipo);
        }

        if ($cidade !== '') {
            $query->where('cidade', 'like', "%{$cidade}%");
        }

        switch ($ordenar) {
            case 'nome_asc':
                $query->orderBy('nome');
                break;
            case 'nome_desc':
                $query->orderByDesc('nome');
                break;
            case 'mais_vendas':
                $query->orderByDesc('vendas_count')->orderBy('nome');
                break;
            case 'antigos':
                $query->orderBy('id');
                break;
            default:
                $query->orderByDesc('id');
                break;
        }

        $clientes = $query->paginate(10)->withQueryString();

        $totalClientes = Cliente::count();
        $totalFiltrado = $clientes->total();
        $clientesFisicos = Cliente::where('tipo_pessoa', 'F')->count();
        $clientesJuridicos = Cliente::where('tipo_pessoa', 'J')->count();

        $cidades = Cliente::query()
            ->whereNotNull('cidade')
            ->where('cidade', '!=', '')
            ->orderBy('cidade')
            ->pluck('cidade')
            ->unique()
            ->values();

        return view('clientes.clientes', compact(
            'clientes',
            'busca',
            'tipo',
            'cidade',
            'ordenar',
            'totalClientes',
            'totalFiltrado',
            'clientesFisicos',
            'clientesJuridicos',
            'cidades'
        ));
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

        $totalGasto = $cliente->vendas->sum('valor_total');
        $totalVendas = $cliente->vendas->count();
        $ultimaVenda = $cliente->vendas->sortByDesc('data_venda')->first();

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

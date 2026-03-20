<?php
 namespace App\Http\Controllers;

use App\Models\Venda;
use App\Models\Cliente;
use Illuminate\Http\Request;

class VendasController extends Controller
{
    public function index()
    {
        $vendas = Venda::with('cliente')->get();
        $clientes = Cliente::all();

        return view('vendas.vendas', compact('vendas','clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'produto' => 'required|string|max:255',
            'valor' => 'required|numeric',
            'data_venda' => 'required|date',
            'status' => 'required|string|max:100',
            'observacao' => 'nullable|string',
        ]);

        Venda::create($request->all());

        return redirect('/vendas');
    }
    public function destroy(Venda $venda)
    {
        $venda->delete();
        return redirect('/vendas');
    }
}

<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Venda;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VendasController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ProfileController;

Route::get('/', fn() => redirect()->route('home'));

Route::middleware('auth')->group(function () {

    Route::get('/home', function () {
        $clientesTotal = Cliente::count();
        $produtosTotal = Produto::count();
        $vendasTotal = Venda::count();
        $faturamentoTotal = Venda::sum('valor_total');

        $vendasHoje = Venda::whereDate('data_venda', now()->toDateString())->count();

        $faturamentoMes = Venda::whereYear('data_venda', now()->year)
            ->whereMonth('data_venda', now()->month)
            ->sum('valor_total');

        $produtosSemEstoque = Produto::where('estoque', '<=', 0)->count();

        $produtosEstoqueBaixo = Produto::where('estoque', '>', 0)
            ->where('estoque', '<=', 5)
            ->count();

        $ultimasVendas = Venda::with('cliente')
            ->orderByDesc('data_venda')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $produtosMaisVendidos = Produto::select(
                'produtos.id',
                'produtos.nome',
                'produtos.estoque',
                DB::raw('COALESCE(SUM(item_vendas.quantidade), 0) as total_vendido')
            )
            ->leftJoin('item_vendas', 'produtos.id', '=', 'item_vendas.produto_id')
            ->groupBy('produtos.id', 'produtos.nome', 'produtos.estoque')
            ->orderByDesc('total_vendido')
            ->orderBy('produtos.nome')
            ->take(6)
            ->get();

        $alertasEstoque = Produto::where('estoque', '<=', 5)
            ->orderBy('estoque')
            ->orderBy('nome')
            ->take(8)
            ->get();

        $topClientes = Cliente::select(
                'clientes.id',
                'clientes.nome',
                DB::raw('COUNT(vendas.id) as total_vendas'),
                DB::raw('COALESCE(SUM(vendas.valor_total), 0) as total_gasto')
            )
            ->leftJoin('vendas', 'clientes.id', '=', 'vendas.cliente_id')
            ->groupBy('clientes.id', 'clientes.nome')
            ->orderByDesc('total_gasto')
            ->orderByDesc('total_vendas')
            ->take(5)
            ->get();

        $vendasPorMesBruto = Venda::selectRaw('MONTH(data_venda) as mes, COALESCE(SUM(valor_total),0) as total')
            ->whereYear('data_venda', now()->year)
            ->groupByRaw('MONTH(data_venda)')
            ->orderByRaw('MONTH(data_venda)')
            ->get();

        $meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        $valoresMes = array_fill(0, 12, 0);

        foreach ($vendasPorMesBruto as $item) {
            $index = ((int) $item->mes) - 1;
            if ($index >= 0 && $index < 12) {
                $valoresMes[$index] = (float) $item->total;
            }
        }

        return view('home.home', compact(
            'clientesTotal',
            'produtosTotal',
            'vendasTotal',
            'faturamentoTotal',
            'vendasHoje',
            'faturamentoMes',
            'produtosSemEstoque',
            'produtosEstoqueBaixo',
            'ultimasVendas',
            'produtosMaisVendidos',
            'alertasEstoque',
            'topClientes',
            'meses',
            'valoresMes'
        ));
    })->name('home');

    Route::get('/dashboard', fn() => redirect()->route('home'))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/clientes', [ClienteController::class, 'clientes']);
    Route::get('/clientes/novo', [ClienteController::class, 'create']);
    Route::post('/clientes', [ClienteController::class, 'store']);
    Route::get('/clientes/{cliente}', [ClienteController::class, 'show']);
    Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit']);
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update']);
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy']);

    Route::get('/vendas', [VendasController::class, 'index']);
    Route::post('/vendas', [VendasController::class, 'store']);
    Route::delete('/vendas/{venda}', [VendasController::class, 'destroy']);

    Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
    Route::get('/produtos/novo', [ProdutoController::class, 'create'])->name('produtos.create');
    Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
    Route::get('/produtos/{produto}/editar', [ProdutoController::class, 'edit'])->name('produtos.edit');
    Route::put('/produtos/{produto}', [ProdutoController::class, 'update'])->name('produtos.update');
    Route::delete('/produtos/{produto}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');
});

require __DIR__ . '/auth.php';

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VendasController;
use App\Http\Controllers\ProdutoController;

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', function () {
    return view('home.home');
});

// Clientes
Route::get('/clientes',                  [ClienteController::class, 'clientes']);
Route::get('/clientes/novo',             [ClienteController::class, 'create']);
Route::post('/clientes',                 [ClienteController::class, 'store']);
Route::get('/clientes/{cliente}',        [ClienteController::class, 'show']);
Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit']);
Route::put('/clientes/{cliente}',        [ClienteController::class, 'update']);
Route::delete('/clientes/{cliente}',     [ClienteController::class, 'destroy']);

// Vendas
Route::get('/vendas',              [VendasController::class, 'index']);
Route::post('/vendas',             [VendasController::class, 'store']);
Route::delete('/vendas/{venda}',   [VendasController::class, 'destroy']);

// Produtos
Route::get('/produtos',                   [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/novo',              [ProdutoController::class, 'create'])->name('produtos.create');
Route::post('/produtos',                  [ProdutoController::class, 'store'])->name('produtos.store');
Route::get('/produtos/{produto}/editar',  [ProdutoController::class, 'edit'])->name('produtos.edit');
Route::put('/produtos/{produto}',         [ProdutoController::class, 'update'])->name('produtos.update');
Route::delete('/produtos/{produto}',      [ProdutoController::class, 'destroy'])->name('produtos.destroy');

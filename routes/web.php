<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/home');
});
Route::get('/home', function () {
    return view('clientes.home');
});
Route::get('/clientes', [ClienteController::class, 'clientes']);
Route::get('/clientes/novo', [ClienteController::class, 'create']);
Route::post('/clientes', [ClienteController::class, 'store']);
Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy']);
Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit']);
Route::put('/clientes/{cliente}', [ClienteController::class, 'update']);

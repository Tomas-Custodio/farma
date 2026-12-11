<?php

use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\CarrinhoItemController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\EncomendaController;
use App\Http\Controllers\EncomendaItemController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\VendaItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('categorias', CategoriaController::class);
Route::resource('produtos', ProdutoController::class);
Route::resource('lotes', LoteController::class);
Route::resource('encomendas', EncomendaController::class);
Route::resource('empresas', EmpresaController::class);
Route::resource('encomenda-itens', EncomendaItemController::class);
Route::resource('vendas', VendaController::class);
Route::resource('venda-itens', VendaItemController::class);
Route::resource('carrinhos', CarrinhoController::class);
Route::get('carrinho-itens', [CarrinhoItemController::class, 'index']);
Route::post('carrinho-itens', [CarrinhoItemController::class, 'add']);
Route::patch('carrinho-itens/{carrinhoItem}/aumentar', [CarrinhoItemController::class, 'aumentar']);
Route::patch('carrinho-itens/{carrinhoItem}/diminuir', [CarrinhoItemController::class, 'diminuir']);
Route::delete('carrinho-itens/{carrinhoItem}', [CarrinhoItemController::class, 'delete']);

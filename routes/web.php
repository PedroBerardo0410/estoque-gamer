<?php

use App\Http\Controllers\MovimentacaoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdutoController::class, 'index'])->name('home');

Route::get('/dashboard', [ProdutoController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/produtos/create', [ProdutoController::class, 'create'])->name('produtos.create');
    Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');

    Route::get('/produtos/{produto}/edit', [ProdutoController::class, 'edit'])->name('produtos.edit');
    Route::put('/produtos/{produto}', [ProdutoController::class, 'update'])->name('produtos.update');
    Route::delete('/produtos/{produto}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');

    Route::get('/movimentacoes', [MovimentacaoController::class, 'index'])->name('movimentacoes.index');
    Route::get('/movimentacoes/create', [MovimentacaoController::class, 'create'])->name('movimentacoes.create');
    Route::post('/movimentacoes', [MovimentacaoController::class, 'store'])->name('movimentacoes.store');

    Route::get('/movimentacoes/{movimentacao}/edit', [MovimentacaoController::class, 'edit'])->name('movimentacoes.edit');
    Route::put('/movimentacoes/{movimentacao}', [MovimentacaoController::class, 'update'])->name('movimentacoes.update');
    Route::delete('/movimentacoes/{movimentacao}', [MovimentacaoController::class, 'destroy'])->name('movimentacoes.destroy');
});

Route::get('/produtos/{produto}', [ProdutoController::class, 'show'])->name('produtos.show');

require __DIR__ . '/auth.php';
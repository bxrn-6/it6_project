<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;

Route::get('/', function () {
    return redirect('/stocks');
});

Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');

Route::get('/stocks/create', [StockController::class, 'create'])->name('stocks.create');

Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');

Route::get('/stocks/{id}/edit', [StockController::class, 'edit'])->name('stocks.edit');

Route::put('/stocks/{id}', [StockController::class, 'update'])->name('stocks.update');

Route::delete('/stocks/{id}', [StockController::class, 'destroy'])->name('stocks.destroy');
?>
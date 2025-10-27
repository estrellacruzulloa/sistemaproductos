<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::post('/productos/store', [ProductoController::class, 'store'])->name('productos.store');
Route::put('/productos/update/{id}', [ProductoController::class, 'update'])->name('productos.update');
Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');

Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');


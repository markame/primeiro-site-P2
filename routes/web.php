<?php

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/boasvindas', function () {
    return view ('boasvindas');
});

Route::get('/produto/novo',[ProdutoController::class,'create']
)->name('new_produto');

Route::post('/produto/novo',[ProdutoController::class,'store']
)->name('store_produto');

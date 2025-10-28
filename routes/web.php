<?php

use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/clientes', [ClienteController::Class, 'index']);
Route::get('/clientes', [ClienteController::Class, 'buscar'])->name('clientes.buscar');

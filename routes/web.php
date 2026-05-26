<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function (Request $request) {
    Log::info("Meu dado");
    return "Hello World";
});

Route::get('/ola', function () {
    $logado = true;
    $nome = "Amanda";
    return view('ola', [
        'logado' => $logado, 
        'nome' => $nome
    ]);
    return view('ola', compact('logado', 'nome'));
});


Route::get('/lista', function () {
    $lista = ['Agbê', 'Caixa', 'Goguê', 'Alfaia'];
    return view('lista', compact('lista'));
});

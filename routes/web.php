<?php

use App\Http\Controllers\CursoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('mi_vista', function(){
    return view('mi_vista');
});

Route::get('Suma', function(){
    return view('Suma');
});

Route::get('Resta', function(){
    return view('Resta');
});

Route::get('Multiplicacion', function(){
    return view('Multiplicacion');
});

Route::get('/user', [ UserController:: class, 'index']);

Route::get('/user/edit', [ UserController:: class, 'edit']);
Route::post('/user/update', [ UserController:: class, 'update']);

Route::get('/curso', [ CursoController:: class, 'index']);

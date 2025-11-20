<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use GuzzleHttp\Client;

Route::get('/', [ ApiController:: class, 'traerDatos']);

Route::get('mi_vista', function(){
    return view('mi_vista');
});

Route::get('/user', [ UserController:: class, 'index']);

#actu
Route::get('/user/edit', [ UserController:: class, 'edit']);
Route::post('/user/update', [ UserController:: class, 'update']);

Route::get('/curso', [ CursoController:: class, 'index']);

#crear o crear_nuevo_usuario en class
Route::get('/user/create', [ UserController:: class, 'create']);
Route::post('/user/store', [ UserController:: class, 'store']);

#delete

Route:: get('/user/delete', [UserController:: class, 'delete']);

#client


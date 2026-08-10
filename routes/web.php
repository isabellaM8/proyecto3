<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');
});

// Ruta Punto 2.1
Route::get('/consulta/join-coche-revision', [ConsultasController::class, 'cochesConRevisionesJoin']);

// Ruta Punto 2.2
Route::get('/consulta/cliente/{id}', [ConsultasController::class, 'clienteConCochesYRevisiones']);

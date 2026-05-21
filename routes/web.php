<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChamadoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [ChamadoController::class, 'index']);

Route::get('/chamado', [ChamadoController::class, 'create']);
Route::post('/chamado', [ChamadoController::class, 'store']);

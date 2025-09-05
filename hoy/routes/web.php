<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContratosController;

Route::get('/', function () {
    return redirect()->route('contratos.index');
});


Route::resource('contratos', ContratosController::class);

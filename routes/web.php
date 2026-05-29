<?php

use App\Http\Controllers\NotaController;
use Illuminate\Support\Facades\Route;

// Redirección automática de la raíz a nuestra lista de notas
Route::get('/', function () {
    return redirect()->route('notas.index');
});

// El recurso RESTful completo para el CRUD 
Route::resource('notas', NotaController::class);
<?php

use App\Http\Controllers\CursoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\InscripcionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('cursos', CursoController::class);
    Route::resource('personas', PersonaController::class);
    Route::resource('inscripciones', InscripcionController::class);
});

require __DIR__.'/auth.php';
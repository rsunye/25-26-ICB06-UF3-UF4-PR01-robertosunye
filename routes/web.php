<?php

use App\Http\Controllers\JugadorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('jugadores.index');
});

Route::get('/jugadores', [JugadorController::class, 'index'])->name('jugadores.index');
Route::post('/jugadores/{id}/aumentar', [JugadorController::class, 'aumentarNivel'])->name('jugadores.aumentar');
Route::post('/jugadores/{id}/reducir', [JugadorController::class, 'reducirNivel'])->name('jugadores.reducir');

// Ruta para estadísticas (opcional)
Route::get('/estadisticas', [JugadorController::class, 'estadisticas']);
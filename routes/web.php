<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipamentoController;

/*
|--------------------------------------------------------------------------
| Rotas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Rotas protegidas (login obrigatório)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [EquipamentoController::class, 'index'])->name('dashboard');

    // CRUD
    Route::post('/equipamentos', [EquipamentoController::class, 'store']);
    Route::get('/excluir/{id}', [EquipamentoController::class, 'destroy']);

    // Empréstimo
    Route::post('/emprestar/{id}', [EquipamentoController::class, 'emprestar']);
    Route::get('/devolver/{id}', [EquipamentoController::class, 'devolver']);
});

/*
|--------------------------------------------------------------------------
| Auth (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
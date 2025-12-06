<?php

use App\Http\Controllers\Clientes\ClienteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/login');


Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->group(function () {

        Route::prefix('clientes')->group(function () {

            Route::get('/', [ClienteController::class, 'index'])
                ->name('clientes.index');

            Route::get('/datatable', [ClienteController::class, 'datatable'])
                ->name('clientes.datatable');

            Route::post('/adicionar', [ClienteController::class, 'adicionar'])
                ->name('clientes.store');

            Route::post('/atualizar', [ClienteController::class, 'atualizar'])
                ->name('clientes.update');

            Route::delete('/excluir', [ClienteController::class, 'excluir'])
                ->name('clientes.destroy');
        });
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rotas liberadas (Sem login necessário)
|
*/

// 🏠 Tela Inicial
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);

// 🎮 GRUPO DE ROTAS DO JOGO
// Removido o 'middleware' => 'auth'. Agora é acesso livre.
Route::prefix('game')->name('character.')->group(function () {

    // 1. 🧙‍♂️ Criação e Seleção
    Route::get('/', [GameController::class, 'index'])->name('index'); 
    Route::get('/create', [GameController::class, 'create'])->name('create');
    Route::post('/store', [GameController::class, 'store'])->name('store');

    // 2. 📜 Tutorial e História
    Route::get('/tutorial/{id}', [GameController::class, 'tutorial'])->name('tutorial');

    // 3. ✨ Alocação de Pontos
    Route::get('/allocate/{id}', [GameController::class, 'allocate'])->name('allocate');
    Route::post('/allocate/{id}', [GameController::class, 'storeAllocation'])->name('allocate.store');

    // 4. ⚔️ Fases de Batalha
    Route::get('/play/{id}', [GameController::class, 'play'])->name('play');
    Route::get('/play2/{id}', [GameController::class, 'play2'])->name('play2');
    Route::get('/play3/{id}', [GameController::class, 'play3'])->name('play3');

    // 5. 💰 Loja
    Route::get('/shop/{id}', [GameController::class, 'shop'])->name('shop');
    Route::post('/shop/buy/{id}', [GameController::class, 'buyItem'])->name('shop.buy');

    // 6. 💾 Funcionalidades AJAX
    Route::post('/save-progress/{id}', [GameController::class, 'saveProgress'])->name('saveProgress');
    Route::post('/update/{id}', [GameController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [GameController::class, 'destroy'])->name('delete');

});
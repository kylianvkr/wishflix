<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])
    ->name('home');

Route::get('/game/{id}', [GameController::class, 'show'])
    ->whereNumber('id')
    ->name('game.show');

Route::get('/game/create', [GameController::class, 'create'])->name('game.create');

Route::post('/game', [GameController::class, 'store'])->name('game.store');

Route::get('/wishlist', [GameController::class, 'wishlist'])
    ->name('wishlist');

Route::get('/login', [GameController::class, 'login'])
    ->name('login');

Route::get('/hello', function () {
    return 'Hello Wishflix';
});

Route::get('/hello/{name}', function (string $name) {
    return 'Hello '.$name;
});
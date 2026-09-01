<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/games', [GameController::class, 'index'])
    ->name('games.index');
Route::get('/games/sale', [GameController::class, 'sale'])
    ->name('games.sale');
Route::get('/games/top', [GameController::class, 'top'])
    ->name('games.top');

Route::get('/games/{product}', [GameController::class, 'show'])
    ->name('games.show');
Route::post('/games/{product}/buy', [GameController::class, 'buy'])
    ->middleware('auth')
    ->name('games.buy');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';

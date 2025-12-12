<?php

use App\Http\Controllers\ProfileController;
use App\http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

// HOME
Route::get('/', [LinkController::class, 'index'])->name('home');

// DASHBOARD route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// PROTECTED route
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('links', LinkController::class)->except(['index']);
});

require __DIR__ . '/auth.php';

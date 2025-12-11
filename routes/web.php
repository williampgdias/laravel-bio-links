<?php

use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

// Main Page - List all links
Route::get('/', [LinkController::class, 'index'])->name('links.index');

Route::resource('links', LinkController::class)->except(['index']);

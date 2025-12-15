<?php

use App\Models\Link;
use Illuminate\Support\Facades\Route;

Route::get('/links', function () {
    return Link::all();
});

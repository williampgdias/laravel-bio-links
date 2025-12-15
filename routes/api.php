<?php

use App\Models\Link;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/links', function () {
    return Link::all();
});

Route::post('/links', function (Request $request) {
    $validated = $request->validate([
        'title' => 'required|max:255',
        'url' => 'required|url',
    ]);

    // Create
    $link = Link::create($validated);

    // Return the JSON and code 201 (created)
    return response()->json($link, 201);
});

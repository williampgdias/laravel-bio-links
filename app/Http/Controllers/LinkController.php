<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function index()
    {
        // Get all links from database (SELECT * FROM links)
        $links = Link::all();

        // Return the view with the data
        return view('index', ['links' => $links]);
    }

    // Show the form to create a new link
    public function create()
    {
        return view('links.create');
    }

    // Store the new link in the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'url' => 'required|url'
        ]);

        Link::create($validated);

        return redirect()->route('links.index');
    }
}

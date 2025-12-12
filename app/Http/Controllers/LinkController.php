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
        return view('links.index', ['links' => $links]);
        // return view('links.index', compact('links'));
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

        return redirect()->route('home');
    }

    // Show the Edit form
    public function edit(Link $link)
    {
        return view('links.edit', compact('link'));
    }

    // Refresh the DB
    public function update(Request $request, Link $link)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'url' => 'required|url'
        ]);

        $link->update($validated);

        return redirect()->route('home');
    }

    // Delete from DB
    public function destroy(Link $link)
    {
        $link->delete();

        return redirect()->route('home');
    }
}

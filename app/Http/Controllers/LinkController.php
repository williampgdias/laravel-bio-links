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
}
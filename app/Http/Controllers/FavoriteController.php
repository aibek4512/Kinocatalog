<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Movie $movie)
    {
        $request->user()->favorites()->toggle($movie->id);
        return back()->with('success', 'Избранное обновлено.');
    }

    public function index(Request $request)
    {
        $movies = $request->user()->favorites()->paginate(12);
        return view('favorites.index', compact('movies'));
    }
}

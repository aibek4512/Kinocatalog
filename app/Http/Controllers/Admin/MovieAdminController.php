<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieAdminController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->paginate(10);

        return view('admin.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateMovie($request);
        Movie::create($validated);

        return redirect()->route('admin.movies.index')->with('success', 'Фильм добавлен.');
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $this->validateMovie($request);
        $movie->update($validated);

        return redirect()->route('admin.movies.index')->with('success', 'Фильм обновлён.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'Фильм удалён.');
    }

    private function validateMovie(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'genre' => ['required', 'string', 'max:100'],
            'release_year' => ['required', 'integer', 'min:1888', 'max:2100'],
            'rating' => ['required', 'numeric', 'min:0', 'max:10'],
            'poster' => ['nullable', 'url', 'max:2048'],
            'backdrop' => ['nullable', 'url', 'max:2048'],
            'duration' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'country' => ['nullable', 'string', 'max:100'],
            'trailer_url' => ['nullable', 'url', 'max:2048'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'is_premium' => ['nullable', 'boolean'],
        ]);

        $validated['is_premium'] = $request->boolean('is_premium');

        return $validated;
    }
}

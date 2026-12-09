<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query();

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('genre', 'like', "%{$term}%")
                  ->orWhere('country', 'like', "%{$term}%");
            });
        }

        foreach (['genre', 'country', 'release_year'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', $request->input('min_rating'));
        }

        if ($request->input('type') === 'free') {
            $query->where('is_premium', false);
        } elseif ($request->input('type') === 'premium') {
            $query->where('is_premium', true);
        }

        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'rating' => $query->orderByDesc('rating'),
            'year' => $query->orderByDesc('release_year'),
            'title' => $query->orderBy('title'),
            default => $query->latest(),
        };

        $movies = $query->paginate(15)->withQueryString();
        $genres = Movie::query()->select('genre')->distinct()->orderBy('genre')->pluck('genre');
        $years = Movie::query()->select('release_year')->distinct()->orderByDesc('release_year')->pluck('release_year');

        return view('movies.index', compact('movies', 'genres', 'years'));
    }

    public function show(Movie $movie)
    {
        $movie->load(['reviews.user']);
        return view('movies.show', compact('movie'));
    }

    public function watch(Movie $movie)
    {
        if ($movie->is_premium && (!auth()->check() || !auth()->user()->hasActiveSubscription())) {
            return redirect()->route('subscription.index')->with('notice', 'Для просмотра этого фильма нужна активная Premium-подписка.');
        }

        if (!$movie->video_url) {
            return redirect()->route('movies.show', $movie)->with('notice', 'Видео для этого фильма пока не добавлено.');
        }

        return view('movies.player', compact('movie'));
    }
}

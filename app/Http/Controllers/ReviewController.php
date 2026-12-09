<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Movie $movie)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:10'],
            'comment' => ['required', 'string', 'min:3', 'max:3000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'movie_id' => $movie->id],
            $data
        );

        $this->refreshMovieRating($movie);

        return back()->with('success', 'Отзыв сохранён.');
    }

    public function destroy(Request $request, Review $review)
    {
        abort_unless($review->user_id === $request->user()->id || $request->user()->role === 'admin', 403);
        $movie = $review->movie;
        $review->delete();
        $this->refreshMovieRating($movie);

        return back()->with('success', 'Отзыв удалён.');
    }

    private function refreshMovieRating(Movie $movie): void
    {
        $average = $movie->reviews()->avg('rating');
        $movie->update(['rating' => $average ? round($average, 1) : 0]);
    }
}

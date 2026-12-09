<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Movie extends Model
{
    protected $fillable = [
        'title', 'description', 'genre', 'release_year', 'rating', 'poster',
        'backdrop', 'duration', 'country', 'trailer_url', 'video_url', 'is_premium',
    ];

    protected function casts(): array
    {
        return ['is_premium' => 'boolean', 'rating' => 'decimal:1'];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}

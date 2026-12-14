<?php

namespace App\Models;

use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
     use Searchable;

    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
        ];
    }

    protected $guarded = [];

protected $casts = ['cast' => 'array', 'release_date' => 'date'];

// Works for both TMDB posters and images you uploaded by hand
public function getPosterUrlAttribute(): ?string
{
    if ($this->poster_path) {
        return config('services.tmdb.image_base') . 'w500' . $this->poster_path;
    }
    return $this->image ? asset('storage/' . $this->image) : null;
}
}

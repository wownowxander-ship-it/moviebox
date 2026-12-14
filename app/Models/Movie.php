<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Scout\Searchable;
use Laravel\Scout\Attributes\SearchUsingFullText;

class Movie extends Model
{
    use Searchable;

    protected $fillable = [ 'tmdb_id',
    'title',
    'description',
    'rating',
    'poster_path',
    'backdrop_path',
    'trailer_key',
    'cast',
    'release_date',];
    

    protected function casts(): array
{
    return [
        'release_date' => 'date',
    ];
}

    #[SearchUsingFullText(['title', 'description'])]
    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
        ];
    }

    protected $casts = [

    'cast' => 'array',];
    
}
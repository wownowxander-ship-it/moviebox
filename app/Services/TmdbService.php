<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\Movie;

class TmdbService
{
   protected function client()
{
    return Http::baseUrl(config('services.tmdb.base_url'))
        ->withToken(config('services.tmdb.token'))
        ->acceptJson()
        ->timeout(10)
        ->retry(4, 1000);
}

    public function trending(string $window = 'week'): array
    {
        return Cache::remember("tmdb.trending.$window", now()->addHours(6), fn () =>
            $this->client()->get("trending/movie/$window")->throw()->json('results')
        );
    }

    public function search(string $query): array
    {
        return $this->client()->get('search/movie', ['query' => $query])
            ->throw()->json('results');
    }

    public function details(int $id): array
    {
        return Cache::remember("tmdb.movie.$id", now()->addDay(), fn () =>
            $this->client()->get("movie/$id", [
                'append_to_response' => 'credits,videos',
            ])->throw()->json()
        );
    }

public function import(int $tmdbId): Movie
    {
        $m = $this->details($tmdbId);

        $trailer = collect($m['videos']['results'] ?? [])
            ->first(fn ($v) => $v['site'] === 'YouTube' && $v['type'] === 'Trailer');

        $cast = collect($m['credits']['cast'] ?? [])->take(10)->map(fn ($c) => [
            'name' => $c['name'],
            'character' => $c['character'],
            'photo' => $c['profile_path'],
        ])->all();

        return Movie::updateOrCreate(['tmdb_id' => $m['id']], [
            'title' => $m['title'],
            'description' => $m['overview'],
            'rating' => 'TMDB ' . round($m['vote_average'], 1),
            'poster_path' => $m['poster_path'],
            'backdrop_path' => $m['backdrop_path'],
            'trailer_key' => $trailer['key'] ?? null,
            'cast' => $cast,
            'release_date' => $m['release_date'] ?: null,
        ]);
    }
}
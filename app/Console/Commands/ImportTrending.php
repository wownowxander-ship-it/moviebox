<?php

namespace App\Console\Commands;

use App\Services\TmdbService;
use Illuminate\Console\Command;

class ImportTrending extends Command
{
    protected $signature = 'movies:import-trending';

    protected $description = "Import this week's trending movies from TMDB";

    public function handle(TmdbService $tmdb): void
    {
        foreach ($tmdb->trending() as $movie) {
            $tmdb->import($movie['id']);
            $this->info("Imported {$movie['title']}");
        }
    }
}
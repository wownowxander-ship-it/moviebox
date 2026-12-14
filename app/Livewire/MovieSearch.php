<?php

namespace App\Livewire;
use Illuminate\Support\Facades\Http;
use App\Models\Post;
use Livewire\Component;

class MovieSearch extends Component
{
     public string $search = '';  
    public string $query = '';

   public function render()
{
    $posts = [];
    
    if (strlen($this->search) >= 2) {
    $posts = Http::withToken(config('services.tmdb.token'))
    ->get('https://api.themoviedb.org/3/search/movie', ['query' =>$this->search,])
         ->json('results',[]);
    }  



    return view('livewire.movie-search', ['posts' => $posts]);
}
}
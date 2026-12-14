<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Movie;

class HomeController extends Controller
{
    public function homepage()
    {
$posts = Movie::latest()->get();
  return view ('welcome', compact('posts'));
    }

    public function movies()
    {
         $movies = Movie::latest()->get();

    return view('pages.movies', compact('movies'));
    }

      public function newsandblog()
    {
        return view ('pages.newsandblogs');
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [AuthController::class, 'index'])->name('home');

Route::post('/admin/logout', [AdminController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

 Route::get('addmovie', [AdminController::class, 'addmovie']);   

  Route::post('addmovie', [AdminController::class, 'storemovie']);   


Route::get('index', function(){
    return view ('admin.index');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/addmovie', [AdminController::class, 'addmovie']);
});

Route::get('/showmovies', [AdminController::class, 'showmovies'])
    ->middleware(['auth']);

Route::get('delete_post{post}', [AdminController::class, 'destroy'])->name('delete_post');


Route::get('/', [HomeController::class, 'homepage']);

Route::get('/movies', [HomeController::class, 'movies'])->name('pages.movies');

Route::get('/newsandblogs', [HomeController::class, 'newsandblog'])->name('pages.newsandblogs');
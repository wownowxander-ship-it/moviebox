<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
 public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('/');
}

public function addmovie()
{
    return view ('admin.addmovie');
}

public function storemovie(Request $request)
{
    $post =new post;
    $post->title = $request->title;
    $post->rating = $request->rating;
    $post->description = $request->description;
    $post->image = $request->file('image')->store('movies', 'public');
    $post->save();
    return redirect()->back();

    
}

public function showmovies()
{
    $post = post::all();
  return view ('admin.showmovies', compact('post'));
}



public function edit(Post $post)
{
    return view('admin.editmovie', compact('post'));
}

public function update(Request $request, Post $post)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'rating'      => 'required',
        'description' => 'required',
        'image'       => 'nullable|image|max:2048',
    ]);

    $post->title = $request->title;
    $post->rating = $request->rating;
    $post->description = $request->description;

    // Only replace the image if a new one was uploaded
    if ($request->hasFile('image')) {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->image = $request->file('image')->store('movies', 'public');
    }

    $post->save();

    return redirect('/showmovies');
}


public function destroy($id)
{
    $post=post::find($id);
    $post->delete();
    return redirect()->back()->with('message','Post deleted succesfully');
}
}

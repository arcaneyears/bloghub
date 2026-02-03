<?php

namespace App\Http\Controllers;


use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    //
    public function home(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $user = User::find($request->session()->get('user_id'));
        return view('main.home', ['name' => $user->name,'posts'=>Post::all()]);
    }

    public function profile(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $user = User::find($request->session()->get('user_id'));
        return view('main.profile', ['name' => $user->name,'email'=>$user->email,'posts' => $user->posts]);


    }



    public function createForm(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $user = User::find($request->session()->get('user_id'));
        return view('main.create',['name' => $user->name]);
    }

    public function postStore(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $user = User::find($request->session()->get('user_id'));

        $validated = $request->validate([
            'title' => 'required|min:3|max:255|unique:posts,title',
            'content' => 'required|min:10',
        ]);

        Post::create([
            'title'=>$validated['title'],
            'content'=>$validated['content'],
            'author'=> $user->name]);

        return redirect()->route('home');
    }

    public function favorites(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $user = User::find($request->session()->get('user_id'));

        $favoritePostsIDs = DB::table("favorites")->where('user_id',session('user_id'))->pluck('post_id');
        $favoritePosts = DB::table("posts")->whereIn('id',$favoritePostsIDs)->get();

        return view('main.favorites', ['favoritePosts'=>$favoritePosts,'name'=>$user->name]);

    }
}

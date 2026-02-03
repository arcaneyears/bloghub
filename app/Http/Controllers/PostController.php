<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{


    public function like(Post $post)
    {
        $userId = session('user_id');

        $exists = DB::table('likes')->where('user_id',$userId)->where('post_id',$post->id)->exists();

        if($exists){
            DB::table('likes')
                ->where('user_id', $userId)
                ->where('post_id', $post->id)
                ->delete();
            $post->decrement('likes');

            return back();
        }else{

            Like::create([
                'post_id' => $post->id,
                'user_id' => $userId,
            ]);


            $post->increment('likes');

            return back();
        }
    }

    public function show(Request $request,Post $post)
    {


        $comments = $post->comments()->whereNull('parent_id')->with('repliesRecursive')->get();



        $user = User::find($request->session()->get('user_id'));
        return view('posts.show', ['post'=>$post, 'comments'=>$comments,'name' => $user->name]);
    }

    public function save(Post $post)
    {
        $userId = session('user_id');

        $exists = DB::table('favorites')
            ->where('user_id', $userId)
            ->where('post_id', $post->id)
            ->exists();

        if ($exists) {
            DB::table('favorites')
                ->where('user_id', $userId)
                ->where('post_id', $post->id)
                ->delete();
        } else {
            DB::table('favorites')->insert([
                'user_id' => $userId,
                'post_id' => $post->id
            ]);
        }

        return back();
    }

    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|min:1'
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => session('user_id'),
            'content' => $validated['content'],
            'parent_id' => $request->parent_id // null или id
        ]);

        return back();
    }


}

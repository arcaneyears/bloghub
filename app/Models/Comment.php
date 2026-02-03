<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Comment extends Model
{
    protected $fillable = [
        'post_id',
        'user_id',
        'content',
        'parent_id'
    ];





    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }


    public function repliesRecursive()
    {
        return $this->hasMany(Comment::class, 'parent_id')
            ->with('repliesRecursive');
    }


    public function allRepliesFlattened(): \Illuminate\Support\Collection
    {
        $all = collect();

        foreach($this->replies as $reply) {
            $all->push($reply);

            $all = $all->merge($reply->allRepliesFlattened());
        }

        return $all;
    }


}

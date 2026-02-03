<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = ['title','content','author','likes','comments'];

    protected $casts=['created_at'];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id','id');
    }


}

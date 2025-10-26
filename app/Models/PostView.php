<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostView extends Model
{
    protected $table = "post_views";
    protected $fillable = [
        'post_id', 'user_id', 'ip_hash', 'ua_hash', 'view_date',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function post(){
        return $this->belongsTo(Post::class);
    }
}

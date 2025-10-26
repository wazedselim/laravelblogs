<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'image',
        'thumb',
        'status',
        'is_home',
        'is_featured',
        'total_views',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function tags(){
        return $this->belongsToMany(Tag::class, 'post_tags')->withTimestamps();
    }

    public function postViews(){
        return $this->hasMany(PostView::class);
    }

    public function bookmarks(){
        return $this->hasMany(Bookmark::class);
    }

    public function scopeFilter($q, $r) {
        return $q
          ->when($r->filled('category_id'), fn($q)=>$q->where('category_id',$r->category_id))
          ->when($r->filled('user_id'),     fn($q)=>$q->where('user_id',$r->user_id))
          ->when($r->filled('status'),      fn($q)=>$q->where('status',$r->status))
          ->when($r->filled('title'), function($q) use($r){
              $t = trim($r->title);
              $q->where(fn($w)=>$w->where('title','like',"%$t%")->orWhere('slug','like',"%$t%"));
          });
    }
}

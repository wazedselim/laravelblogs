<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'avatar',
        'email_verified',
        'otp',
        'bio',
    ];

    protected $attributes = [
        'otp' => '0'
    ];

    public function posts(){
        return $this->hasMany(Post::class);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function bookmarks(){
        return $this->hasMany(Bookmark::class);
    }

    public function postViews(){
        return $this->hasMany(PostView::class);
    }

    public function scopeFilter($q, $r) {
        return $q
          ->when($r->filled('status'),      fn($q)=>$q->where('status',$r->status))
          ->when($r->filled('name'), function($q) use($r){
              $t = trim($r->name);
              $q->where(fn($w)=>$w->where('name','like',"%$t%"));
          });
    }

}

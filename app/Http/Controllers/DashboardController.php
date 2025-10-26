<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;

class DashboardController
{
    public function admin(){
        $posts = Post::count();
        $comments = Comment::count();
        $users = User::count();
        $total_views = Post::sum("total_views");
        return view("dashboard.home", compact("posts", "total_views", "users", "comments"));
    }

    public function user(){
        $posts = Post::count();
        $comments = Comment::count();
        $users = User::count();
        $total_views = Post::sum("total_views");
        return view("dashboard.home", compact("posts", "total_views", "users", "comments"));
    }
}

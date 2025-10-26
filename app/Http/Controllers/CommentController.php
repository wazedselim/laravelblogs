<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController
{
    public function index(){
        $comments = Comment::with('post:id,title')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

        return view("dashboard.posts.comments",compact("comments"));
    }

    public function storeComment(Request $request, $slug){
        $post = Post::where("slug", $slug)->firstOrFail();
        $rules = [
            'body' => ['required', 'string', 'max:2000']
        ];
        if (! $request->user()) {
            $rules['name']  = ['required', 'string', 'max:100'];
            $rules['email'] = ['required', 'email', 'max:150'];
        }

        $data = $request->validate($rules);

        Comment::create([
            'post_id'   => $post->id,
            'user_id'   => $request->user()?->id,
            'name'      => $request->user()?->name ?? ($data['name'] ?? null),
            'email'     => $request->user()?->email ?? ($data['email'] ?? null),
            'body'      => $data['body']
        ]);

        return back()->with('success', 'Comment posted.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Mail\SmtpMail;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class HomeController
{
    public function index(){
        $hero_posts = Post::where("is_home",1)->orderBy("created_at","asc")->limit(5)->get();
        $featured_posts = Post::where("is_featured",1)->orderBy("created_at","asc")->limit(5)->get();
        $latest_posts = Post::orderBy("created_at","desc")->limit(5)->get();
        return view("front.home", compact("hero_posts", "featured_posts", "latest_posts"));
    }

    public function postShow(Request $request, $slug){

        $post = Post::where("slug", $slug)->first();

        if($post){
            $userId = auth()->id();
            $ip     = $request->ip();
            $ua     = (string)($request->userAgent() ?? 'unknown');

            $ipHash = hash('sha256', $ip);
            $uaHash = hash('sha256', $ua);
            $today  = now()->toDateString();

            $existsQuery = DB::table('post_views')->where('post_id', $post->id)
                                                ->where('view_date', $today);

            if ($userId) {
                $existsQuery->where('user_id', $userId);
            } else {
                $existsQuery->where('ip_hash', $ipHash)
                            ->where('user_agent_hash', $uaHash);
            }

            $exists = $existsQuery->exists();

            if (! $exists) {
                DB::table('post_views')->insert([
                    'post_id'         => $post->id,
                    'user_id'         => $userId ?: null,
                    'ip_hash'         => $userId ? null : $ipHash,
                    'user_agent_hash' => $userId ? null : $uaHash,
                    'view_date'       => $today,
                    'count'           => 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);

                DB::table('posts')->where('id', $post->id)->increment('total_views');
            }
            $comments = Comment::where("post_id", $post->id)->orderBy("created_at","desc")->limit(10)->get();
            return view("front.single-post", compact("post", "comments"));
        }else{
            return abort(404);
        }
    }

    public function categoryPosts($slug){
        $category = Category::where('slug', $slug)->firstOrFail();
        if(empty($category)){
            return abort(404);
        }

        $posts = $category->posts()
            ->with('user')
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view("front.category-posts", compact("category", "posts"));
    }

    public function userPosts($id){
        $user = User::where("id", $id)->firstOrFail();
        if(empty($user)){
            return abort(404);
        }
        $posts = $user->posts()
                ->with("category")
                ->where("status","published")
                ->latest("published_at")
                ->paginate(10)
                ->withQueryString();
        return view("front.user-posts", compact("user","posts"));
    }

    public function posts(){
        $posts = Post::where("status","published")
                 ->orderBy("created_at", "DESC")
                 ->paginate(10)
                 ->withQueryString();

        return view("front.all-posts", compact("posts"));
    }

    public function test()
    {
        Mail::to('md.mhhn@gmail.com')->send(new SmtpMail('This is test email from Bloggy site'));
        return response()->json(['status'=>'ok','message'=>'Sent (spam folder check করুন)']);
    }

}

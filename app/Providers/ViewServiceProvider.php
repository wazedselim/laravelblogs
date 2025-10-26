<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('front.components.sidebar', function ($view) {
            $categories = Category::has('posts')
                ->withCount(['posts' => fn($q) => $q->where('status', 'published')])
                ->having('posts_count', '>', 0)
                ->orderByDesc('posts_count')
                ->get(['id','name','slug']);
            $view->with('categories', $categories);

            /* --- If you want cache (uncomment this block) ---
            $categories = Cache::remember('nav_categories_with_counts', 600, function () {
                return Category::has('posts')
                    ->withCount(['posts' => fn($q) => $q->where('status', 'published')])
                    ->having('posts_count', '>', 0)
                    ->orderByDesc('posts_count')
                    ->get(['id','name','slug']);
            });
            */
        });

        View::composer('front.components.sidebar', function ($view) {
            $popular_posts = Post::orderBy("total_views","desc")->limit(3)->get();
            $view->with('popular_posts', $popular_posts);
        });

        View::composer('*', function ($view) {
            $settings = DB::table('settings')->first();
            $view->with('settings', $settings);
        });

        // View::composer('*', function ($view) {
        //     $settings = Cache::remember('site_settings', 600, function () {
        //         return DB::table('settings')->first();
        //     });
        //     $view->with('settings', $settings);
        // });
    }
}

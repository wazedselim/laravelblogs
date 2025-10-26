<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Faker\Factory as Faker;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // 1) IDs prefetch (fast) — random pick per loop
        $userIds     = User::pluck('id')->all();
        $categoryIds = Category::pluck('id')->all();
        if (empty($userIds))     { $userIds = [User::factory()->create()->id]; }
        if (empty($categoryIds)) { $categoryIds = [Category::factory()->create()->id]; }

        for ($i = 0; $i < 25; $i++) {
            $title = $faker->sentence(6, true);

            // same seed for both main & thumb (so image base same থাকবে)
            $seed = (string) Str::uuid();
            $imagePath = "images/posts/{$seed}.jpg";
            $thumbPath = "images/posts/thumbs/{$seed}.jpg";

            // download same-seed images (1200x800 and 400x300)
            $okMain = false; $okThumb = false;
            $resp = Http::timeout(10)->get("https://picsum.photos/seed/{$seed}/1200/800");
            if ($resp->ok()) {
                Storage::disk('public')->put($imagePath, $resp->body());
                $okMain = true;
            }

            $tresp = Http::timeout(10)->get("https://picsum.photos/seed/{$seed}/400/300");
            if ($tresp->ok()) {
                Storage::disk('public')->put($thumbPath, $tresp->body());
                $okThumb = true;
            }

            if (!$okMain) {
                Storage::disk('public')->put($imagePath, random_bytes(256));
            }
            if (!$okThumb) {
                $thumbPath = null; // থাম্ব ব্যর্থ হলে null রাখো
            }

            $post = new Post();
            $post->user_id      = Arr::random($userIds);
            $post->category_id  = Arr::random($categoryIds);
            $post->title        = $title;
            $post->slug         = Str::slug($title).'-'.fake()->unique()->numberBetween(10000, 99999);
            $post->description  = $faker->paragraphs(3, true);
            $post->image        = $imagePath;
            $post->thumb        = $thumbPath;
            $post->status       = $faker->randomElement(['draft', 'published']);
            $post->is_home      = $faker->boolean(20);
            $post->is_featured  = $faker->boolean(10);
            $post->total_views  = $faker->numberBetween(0, 1000);
            $post->published_at = $faker->boolean(70)
                ? Carbon::instance($faker->dateTimeBetween('-60 days', 'now'))
                : null;

            $post->save();
        }
    }


}

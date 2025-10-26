<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Category::truncate();

        // Main categories
        $tech = Category::create([
            'name' => 'Technology',
            'slug' => 'technology',
            'parent_id' => null,
        ]);

        $life = Category::create([
            'name' => 'Lifestyle',
            'slug' => 'lifestyle',
            'parent_id' => null,
        ]);

        $news = Category::create([
            'name' => 'News',
            'slug' => 'news',
            'parent_id' => null,
        ]);

        // Sub categories
        Category::create([
            'name' => 'Programming',
            'slug' => 'programming',
            'parent_id' => $tech->id,
        ]);

        Category::create([
            'name' => 'Gadgets',
            'slug' => 'gadgets',
            'parent_id' => $tech->id,
        ]);

        Category::create([
            'name' => 'Travel',
            'slug' => 'travel',
            'parent_id' => $life->id,
        ]);

        Category::create([
            'name' => 'Food',
            'slug' => 'food',
            'parent_id' => $life->id,
        ]);

        Category::create([
            'name' => 'Politics',
            'slug' => 'politics',
            'parent_id' => $news->id,
        ]);

        Category::create([
            'name' => 'Sports',
            'slug' => 'sports',
            'parent_id' => $news->id,
        ]);
    }
}

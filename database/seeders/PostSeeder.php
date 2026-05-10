<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors= User::where('role', 'author')->get();
        $categories= Category::all();
        $tags= Tag::all();

        
        for($i = 0; $i < 50; $i++) {
            $post = Post::factory()->create([
                'user_id' => $authors->random()->id
            ]);

            $post->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')
            );

            $post->tags()->attach(
                $tags->random(rand(2, 5))->pluck('id')
            );
        }
    }
}

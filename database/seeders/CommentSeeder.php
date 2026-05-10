<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = Post::all();
        $users = User::all();

        for ($i = 0 ; $i < 180 ; $i++){
            Comment::factory()->create([
            'post_id'   => $posts->random()->id,
            'user_id'   => $users->random()->id,
            'parent_id' => null
            ]);
        }

        $comments = Comment::all();

        for($i = 0; $i < 20; $i++) {
        Comment::factory()->create([
            'post_id'   => $posts->random()->id,
            'user_id'   => $users->random()->id,
            'parent_id' => $comments->random()->id
        ]);
    }
    }
}

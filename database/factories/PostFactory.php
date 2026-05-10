<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(2 ,null);
        return [
        'title'=> $title,
        'slug'=> Str::slug($title) . '-' . rand(1, 99999),
        'content'=> fake()->paragraphs(3, true),
        'excerpt'=> fake()->sentence(),
        'status' => fake()->randomElement(['draft', 'published']),
        'featured_image'=> null,
        'views_count'=> fake()->numberBetween(0, 50000),
        'user_id'=> User::factory(),
        'published_at'=> fake()->optional()->dateTime(),
        'is_featured'=> fake()->boolean(20),
        ];
    }
}

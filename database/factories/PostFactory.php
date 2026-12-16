<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = fake()->sentence();
        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5),
            'content' => fake()->paragraphs(3, true),
            'image' => 'images/news_seminar.jpg',
            'type' => fake()->randomElement(['news', 'announcement']),
            'published_at' => now(),
        ];
    }
}

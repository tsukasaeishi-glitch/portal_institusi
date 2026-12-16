<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => 'Mahasiswa ' . fake()->randomElement(['Teknik Informatika', 'Manajemen']),
            'content' => fake()->sentence(10),
            'image' => 'images/rector_portrait.jpg',
        ];
    }
}

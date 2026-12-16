<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        $name = fake()->catchPhrase();
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(3),
            'description' => fake()->paragraph(),
            'image' => 'images/facility_library.jpg',
        ];
    }
}

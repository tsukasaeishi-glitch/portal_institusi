<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteLinkFactory extends Factory
{
    protected $model = SiteLink::class;

    public function definition(): array
    {
        return [
            'label' => fake()->word(),
            'url' => 'https://example.com',
            'order' => fake()->numberBetween(1, 5),
        ];
    }
}

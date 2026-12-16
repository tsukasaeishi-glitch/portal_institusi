<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        $name = fake()->company() . ' Program';
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(3),
            'degree' => 'S1',
            'description' => fake()->paragraph(),
            'accreditation' => 'Unggul',
            'image' => 'images/facility_library.jpg',
        ];
    }
}

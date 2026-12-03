<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Course> */
class CourseFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'code' => fake()->randomElement(['0.0', '2.1', '2.2', '3.1']),
            'name' => Str::ucfirst($name),
            'slug' => Str::slug($name),
            'color' => 'violet',
            'position' => 0,
        ];
    }
}

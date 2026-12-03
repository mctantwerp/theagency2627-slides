<?php

namespace Database\Factories;

use App\Models\Layout;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Layout> */
class LayoutFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $key = fake()->unique()->word();

        return [
            'key' => $key,
            'name' => Str::ucfirst($key),
        ];
    }
}

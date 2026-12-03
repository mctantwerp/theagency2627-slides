<?php

namespace Database\Factories;

use App\Models\Deck;
use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Image> */
class ImageFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'deck_id' => Deck::factory(),
            'name' => fake()->unique()->word().'.png',
            'alt' => fake()->sentence(),
            'directory' => Str::random(32),
            'width' => 1280,
            'height' => 720,
        ];
    }
}

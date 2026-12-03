<?php

namespace Database\Factories;

use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Slide> */
class SlideFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'deck_id' => Deck::factory(),
            'layout_id' => Layout::factory(),
            'position' => 1,
            'title' => fake()->sentence(3),
            'body' => fake()->paragraph(),
            'notes' => null,
        ];
    }
}

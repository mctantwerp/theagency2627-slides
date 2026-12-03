<?php

namespace Database\Factories;

use App\Models\Branding;
use App\Models\BrandingColor;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BrandingColor> */
class BrandingColorFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'branding_id' => Branding::factory(),
            'name' => fake()->colorName(),
            'hex' => '#8c82b4',
            'position' => 1,
        ];
    }
}

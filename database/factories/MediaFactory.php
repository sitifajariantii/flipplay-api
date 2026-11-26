<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Media> */
class MediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => fake()->unique()->words(3, true),
            'category'    => fake()->randomElement(Media::CATEGORIES),
            'genres'      => fake()->randomElements(['action', 'drama', 'romance', 'sports', 'adventure', 'fantasy'], 2),
            'rating'      => fake()->randomFloat(1, 5, 10),
            'synopsis'    => fake()->sentence(),
            'total_units' => fake()->numberBetween(1, 60),
            'creator'     => null,
        ];
    }
}

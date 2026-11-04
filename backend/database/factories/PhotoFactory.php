<?php

namespace Database\Factories;

use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

class PhotoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(array_keys(Photo::CATEGORIES)),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'image_path' => sprintf('images/gallery/photo-%02d.svg', fake()->numberBetween(1, 14)),
        ];
    }
}

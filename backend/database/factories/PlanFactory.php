<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PlanFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Утренний', 'Студенческий', 'Семейный', 'Выходного дня', 'Годовой']);

        return [
            'slug' => Str::slug(Str::ascii($name)).'-'.fake()->unique()->numberBetween(1, 9999),
            'name' => $name,
            'price' => fake()->numberBetween(40, 200),
            'duration_days' => 30,
            'features' => ['Тренажёрный зал', 'Раздевалка и душ'],
            'is_featured' => false,
            'sort' => 0,
        ];
    }
}

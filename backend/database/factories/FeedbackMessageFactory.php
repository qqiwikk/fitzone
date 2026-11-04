<?php

namespace Database\Factories;

use App\Models\FeedbackMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeedbackMessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+375291234567',
            'subject' => fake()->randomElement(FeedbackMessage::SUBJECTS),
            'message' => fake()->randomElement([
                'Хочу попробовать бокс, удобно по вечерам после 19:00.',
                'Подскажите, есть ли скидка на абонемент для студентов?',
                'Интересует персональный тренер для подготовки к забегу на 10 км.',
                'Можно ли прийти на пробное занятие по йоге в субботу?',
                'Хочу записать ребёнка на обучение плаванию.',
            ]),
            'is_processed' => false,
        ];
    }
}

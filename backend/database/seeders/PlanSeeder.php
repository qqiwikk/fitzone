<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'day',
                'name' => 'Дневной',
                'price' => 59,
                'features' => ['Тренажёрный зал до 17:00', 'Кардиозона', 'Раздевалка и душ'],
            ],
            [
                'slug' => 'unlimited',
                'name' => 'Безлимит',
                'price' => 89,
                'is_featured' => true,
                'features' => ['Тренажёрный зал без ограничений', 'Все групповые программы', 'Бассейн', 'Вводная тренировка с тренером'],
            ],
            [
                'slug' => 'premium',
                'name' => 'Премиум',
                'price' => 149,
                'features' => ['Всё из «Безлимита»', '4 персональные тренировки', 'Консультация нутрициолога', 'Гостевые визиты для друга'],
            ],
        ];

        foreach ($plans as $sort => $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                [...$plan, 'duration_days' => 30, 'is_featured' => $plan['is_featured'] ?? false, 'sort' => $sort],
            );
        }
    }
}

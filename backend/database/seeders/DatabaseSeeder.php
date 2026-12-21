<?php

namespace Database\Seeders;

use App\Models\FeedbackMessage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::factory()->admin()->create([
            'name' => 'Тестовый пользователь',
            'email' => 'test@example.com',
        ]);

        $this->call([PlanSeeder::class, PhotoSeeder::class]);

        FeedbackMessage::factory(3)->create();
        FeedbackMessage::factory(2)->for($user)->create([
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }
}

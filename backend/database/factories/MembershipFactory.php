<?php

namespace Database\Factories;

use App\Models\Membership;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MembershipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'plan_id' => Plan::factory(),
            'price' => 89,
            'starts_on' => today(),
            'ends_on' => today()->addDays(29),
            'status' => Membership::PENDING,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => ['status' => Membership::ACTIVE, 'paid_at' => now()]);
    }
}

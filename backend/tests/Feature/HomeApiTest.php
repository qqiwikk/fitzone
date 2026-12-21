<?php

namespace Tests\Feature;

use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_root_describes_api(): void
    {
        $this->getJson('/api')
            ->assertOk()
            ->assertJsonStructure(['name', 'api', 'site', 'frontend']);
    }

    public function test_home_returns_three_latest_photos(): void
    {
        Photo::factory()->create(['title' => 'Старое фото', 'created_at' => now()->subYear()]);
        Photo::factory(3)->create();

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonMissing(['title' => 'Старое фото']);
    }

    public function test_unknown_api_route_returns_json_404(): void
    {
        $this->getJson('/api/no-such-route')
            ->assertNotFound()
            ->assertJson(['message' => 'Маршрут не найден.']);
    }

    public function test_frontend_origin_is_allowed_by_cors(): void
    {
        $this->getJson('/api/home', ['Origin' => 'http://fitzone.test'])
            ->assertHeader('Access-Control-Allow-Origin', 'http://fitzone.test');
    }
}

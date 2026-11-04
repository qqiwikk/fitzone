<?php

namespace Tests\Feature;

use App\Models\FeedbackMessage;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_gets_token(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Мария',
            'email' => 'maria@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])
            ->assertCreated()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']])
            ->assertJsonMissingPath('user.password');

        $user = User::where('email', 'maria@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_registration_validates_password_and_unique_email(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/register', [
            'name' => 'Мария',
            'email' => 'TAKEN@example.com',
            'password' => 'short',
            'password_confirmation' => 'other',
        ])->assertJsonValidationErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_can_login_with_correct_password(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => strtoupper($user->email), 'password' => 'password'])
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonStructure(['token']);
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertJsonValidationErrors(['email' => 'Неверный e-mail или пароль.']);
    }

    public function test_token_gives_access_to_profile(): void
    {
        $user = User::factory()->create(['name' => 'Пётр']);
        $token = $user->createToken('test')->plainTextToken;

        $this->getJson('/api/me', ['Authorization' => "Bearer {$token}"])
            ->assertOk()
            ->assertJsonPath('data.name', 'Пётр');
    }

    public function test_profile_requires_token(): void
    {
        $this->getJson('/api/me')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Требуется вход в аккаунт.']);
    }

    public function test_logout_revokes_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->postJson('/api/logout', [], ['Authorization' => "Bearer {$token}"])->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_profile_lists_only_own_requests_and_photos(): void
    {
        $user = User::factory()->create();
        FeedbackMessage::factory(2)->for($user)->create();
        FeedbackMessage::factory(3)->create();
        Photo::factory()->for($user)->create();
        Photo::factory(4)->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/me/feedback')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson('/api/me/photos')->assertOk()->assertJsonCount(1, 'data');
    }
}

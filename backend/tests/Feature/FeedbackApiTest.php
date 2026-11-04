<?php

namespace Tests\Feature;

use App\Models\FeedbackMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackApiTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Иван Петров',
            'email' => 'Ivan@Example.com',
            'phone' => '+375 29 123-45-67',
            'subject' => FeedbackMessage::SUBJECTS[0],
            'message' => 'Хочу прийти на пробную тренировку вечером.',
            'agreement' => true,
        ], $overrides);
    }

    public function test_subjects_are_listed(): void
    {
        $this->getJson('/api/feedback/subjects')
            ->assertOk()
            ->assertJsonPath('data.0', FeedbackMessage::SUBJECTS[0]);
    }

    public function test_valid_request_is_saved(): void
    {
        $this->postJson('/api/feedback', $this->validData())
            ->assertCreated()
            ->assertJsonStructure(['message', 'data' => ['id', 'subject']]);

        $this->assertDatabaseHas('feedback_messages', [
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'user_id' => null,
        ]);
    }

    public function test_request_with_token_is_linked_to_user(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->postJson('/api/feedback', $this->validData(), ['Authorization' => "Bearer {$token}"])
            ->assertCreated();

        $this->assertDatabaseHas('feedback_messages', ['user_id' => $user->id]);
    }

    public function test_empty_form_returns_validation_errors(): void
    {
        $this->postJson('/api/feedback', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'subject', 'message', 'agreement']);

        $this->assertDatabaseCount('feedback_messages', 0);
    }

    public function test_invalid_values_are_rejected(): void
    {
        $this->postJson('/api/feedback', $this->validData([
            'name' => 'R2-D2',
            'email' => 'not-an-email',
            'phone' => 'abc',
            'subject' => 'Несуществующая тема',
            'message' => 'Коротко',
        ]))->assertJsonValidationErrors(['name', 'email', 'phone', 'subject', 'message']);
    }

    public function test_error_messages_are_in_russian(): void
    {
        $this->postJson('/api/feedback', $this->validData(['email' => '']))
            ->assertJsonValidationErrors(['email' => 'Поле «E-mail» обязательно для заполнения.']);
    }

    public function test_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/feedback', $this->validData());
        }

        $this->postJson('/api/feedback', $this->validData())
            ->assertTooManyRequests()
            ->assertJson(['message' => 'Слишком много запросов. Попробуйте через минуту.']);
    }
}

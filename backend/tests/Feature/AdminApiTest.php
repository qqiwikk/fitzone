<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\AdminController;
use App\Models\FeedbackMessage;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin);

        return $admin;
    }

    public function test_guest_cannot_open_admin_api(): void
    {
        $this->getJson('/api/admin/stats')->assertUnauthorized();
    }

    public function test_regular_user_gets_403(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/admin/stats')
            ->assertForbidden()
            ->assertJson(['message' => 'Доступ только для администратора.']);

        $this->getJson('/api/admin/feedback')->assertForbidden();
        $this->getJson('/api/admin/photos')->assertForbidden();
    }

    public function test_regular_user_cannot_delete_foreign_feedback(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $message = FeedbackMessage::factory()->create();

        $this->deleteJson("/api/admin/feedback/{$message->id}")->assertForbidden();
        $this->assertModelExists($message);
    }

    public function test_profile_shows_admin_flag(): void
    {
        $this->actingAsAdmin();

        $this->getJson('/api/me')->assertJsonPath('data.is_admin', true);
    }

    public function test_new_users_are_not_admins(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Иван',
            'email' => 'ivan@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'is_admin' => true,
        ])->assertCreated()->assertJsonPath('user.is_admin', false);

        $this->assertFalse(User::where('email', 'ivan@example.com')->first()->is_admin);
    }

    public function test_admin_sees_stats(): void
    {
        $this->actingAsAdmin();
        Photo::factory(3)->create();
        FeedbackMessage::factory(2)->create(['is_processed' => false]);
        FeedbackMessage::factory()->create(['is_processed' => true]);

        $this->getJson('/api/admin/stats')
            ->assertOk()
            ->assertJsonPath('data.photos', 3)
            ->assertJsonPath('data.feedback', 3)
            ->assertJsonPath('data.feedback_new', 2);
    }

    public function test_admin_sees_all_feedback_with_pagination(): void
    {
        $this->actingAsAdmin();
        FeedbackMessage::factory(AdminController::FEEDBACK_PER_PAGE + 3)->create();

        $this->getJson('/api/admin/feedback')
            ->assertOk()
            ->assertJsonCount(AdminController::FEEDBACK_PER_PAGE, 'data')
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonStructure(['data' => [['id', 'name', 'email', 'phone', 'subject', 'message', 'is_processed']]]);
    }

    public function test_admin_can_filter_feedback_by_status(): void
    {
        $this->actingAsAdmin();
        FeedbackMessage::factory(2)->create(['is_processed' => false]);
        FeedbackMessage::factory()->create(['is_processed' => true]);

        $this->getJson('/api/admin/feedback?status=new')->assertJsonCount(2, 'data');
        $this->getJson('/api/admin/feedback?status=processed')->assertJsonCount(1, 'data');
        $this->getJson('/api/admin/feedback?status=hack')->assertJsonCount(3, 'data');
    }

    public function test_admin_can_mark_feedback_processed(): void
    {
        $this->actingAsAdmin();
        $message = FeedbackMessage::factory()->create(['is_processed' => false]);

        $this->patchJson("/api/admin/feedback/{$message->id}", ['is_processed' => true])
            ->assertOk()
            ->assertJsonPath('data.is_processed', true)
            ->assertJsonPath('message', 'Заявка отмечена как обработанная.');

        $this->assertTrue($message->fresh()->is_processed);
    }

    public function test_feedback_status_is_validated(): void
    {
        $this->actingAsAdmin();
        $message = FeedbackMessage::factory()->create();

        $this->patchJson("/api/admin/feedback/{$message->id}", ['is_processed' => 'да'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('is_processed');
    }

    public function test_admin_can_delete_feedback(): void
    {
        $this->actingAsAdmin();
        $message = FeedbackMessage::factory()->create();

        $this->deleteJson("/api/admin/feedback/{$message->id}")
            ->assertOk()
            ->assertJson(['message' => 'Заявка удалена.']);

        $this->assertModelMissing($message);
    }

    public function test_admin_sees_all_photos_with_authors(): void
    {
        $this->actingAsAdmin();
        Photo::factory()->for(User::factory()->create(['name' => 'Анна']))->create();

        $this->getJson('/api/admin/photos')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.author', 'Анна');
    }

    public function test_admin_can_delete_any_photo_with_file(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $path = UploadedFile::fake()->image('gym.jpg')->store('photos', 'public');
        $photo = Photo::factory()->for(User::factory()->create())->create(['image_path' => $path]);

        $this->deleteJson("/api/admin/photos/{$photo->id}")
            ->assertOk()
            ->assertJson(['message' => 'Фото удалено.']);

        $this->assertModelMissing($photo);
        Storage::disk('public')->assertMissing($path);
    }
}

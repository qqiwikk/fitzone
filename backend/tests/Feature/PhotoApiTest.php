<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\PhotoController;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PhotoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_photos_are_paginated(): void
    {
        Photo::factory(PhotoController::PER_PAGE + 2)->create();

        $this->getJson('/api/photos')
            ->assertOk()
            ->assertJsonCount(PhotoController::PER_PAGE, 'data')
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonPath('meta.total', PhotoController::PER_PAGE + 2);

        $this->getJson('/api/photos?page=2')->assertJsonCount(2, 'data');
    }

    public function test_photos_can_be_filtered_by_category(): void
    {
        Photo::factory()->create(['category' => 'gym', 'title' => 'Фото зала']);
        Photo::factory()->create(['category' => 'events', 'title' => 'Фото турнира']);

        $this->getJson('/api/photos?category=gym')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Фото зала')
            ->assertJsonPath('data.0.category_name', 'Залы');
    }

    public function test_unknown_category_is_ignored(): void
    {
        Photo::factory(2)->create();

        $this->getJson('/api/photos?category=hack')->assertJsonCount(2, 'data');
    }

    public function test_categories_are_listed(): void
    {
        $this->getJson('/api/photos/categories')
            ->assertOk()
            ->assertJsonPath('data.gym', 'Залы');
    }

    public function test_single_photo_is_returned_with_author(): void
    {
        $user = User::factory()->create(['name' => 'Анна']);
        $photo = Photo::factory()->for($user)->create(['title' => 'Турнир']);

        $this->getJson("/api/photos/{$photo->id}")
            ->assertOk()
            ->assertJsonPath('data.title', 'Турнир')
            ->assertJsonPath('data.author', 'Анна');
    }

    public function test_missing_photo_returns_404(): void
    {
        $this->getJson('/api/photos/999')
            ->assertNotFound()
            ->assertJson(['message' => 'Запись не найдена.']);
    }

    public function test_guest_cannot_upload_photo(): void
    {
        $this->postJson('/api/photos')->assertUnauthorized();
    }

    public function test_regular_user_cannot_upload_photo(): void
    {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/photos', [
            'category' => 'gym',
            'title' => 'Мой зал',
            'image' => UploadedFile::fake()->image('gym.jpg'),
        ])->assertForbidden();

        $this->assertDatabaseCount('photos', 0);
    }

    public function test_admin_can_upload_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->admin()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/photos', [
            'category' => 'results',
            'title' => 'Мой первый жим 100 кг',
            'image' => UploadedFile::fake()->image('bench.jpg', 800, 600),
        ])->assertCreated()->assertJsonPath('data.title', 'Мой первый жим 100 кг');

        $photo = Photo::findOrFail($response->json('data.id'));
        $this->assertSame($user->id, $photo->user_id);
        Storage::disk('public')->assertExists($photo->image_path);
    }

    public function test_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson('/api/photos', [
            'category' => 'gym',
            'title' => 'Вирус',
            'image' => UploadedFile::fake()->create('virus.exe', 10),
        ])->assertUnprocessable()->assertJsonValidationErrors('image');

        $this->assertDatabaseCount('photos', 0);
    }

    public function test_user_can_delete_only_own_photo(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $photo = Photo::factory()->for($owner)->create(['image_path' => 'photos/test.jpg']);
        Storage::disk('public')->put('photos/test.jpg', 'content');

        Sanctum::actingAs(User::factory()->create());
        $this->deleteJson("/api/photos/{$photo->id}")->assertForbidden();
        $this->assertModelExists($photo);

        Sanctum::actingAs($owner);
        $this->deleteJson("/api/photos/{$photo->id}")->assertOk();
        $this->assertModelMissing($photo);
        Storage::disk('public')->assertMissing('photos/test.jpg');
    }
}

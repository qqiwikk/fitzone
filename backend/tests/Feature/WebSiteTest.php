<?php

namespace Tests\Feature;

use App\Http\Controllers\Web\GalleryController;
use App\Models\FeedbackMessage;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_extend_the_base_layout(): void
    {
        foreach (['/', '/about', '/prices', '/schedule', '/gallery', '/contacts', '/login', '/register'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<html lang="ru" data-theme="light">', false)
                ->assertSee('class="header"', false)
                ->assertSee('class="footer"', false);
        }
    }

    public function test_static_page_has_its_own_title_and_active_menu_item(): void
    {
        $this->get('/about')
            ->assertSee('<title>О клубе — FitZone</title>', false)
            ->assertSee('class="active">О клубе</a>', false)
            ->assertSee('Наши тренеры');
    }

    public function test_gallery_pushes_extra_styles_and_scripts_into_layout(): void
    {
        $this->get('/gallery')
            ->assertSee('css/lightbox.css')
            ->assertSee('js/lightbox.js');

        $this->get('/about')->assertDontSee('css/lightbox.css');
    }

    public function test_gallery_is_paginated_and_filtered(): void
    {
        Photo::factory(GalleryController::PER_PAGE + 1)->create(['category' => 'gym']);
        Photo::factory()->create(['category' => 'events', 'title' => 'Турнир по боксу']);

        $this->get('/gallery')
            ->assertSee('class="pagination"', false)
            ->assertSee('из '.(GalleryController::PER_PAGE + 2));

        $this->get('/gallery?category=events')
            ->assertSee('Турнир по боксу')
            ->assertSee('из 1')
            ->assertDontSee('class="pagination"', false);
    }

    public function test_photo_page_shows_photo(): void
    {
        $photo = Photo::factory()->create(['title' => 'Новый зал']);

        $this->get("/gallery/{$photo->id}")->assertOk()->assertSee('Новый зал');
        $this->get('/gallery/999')->assertNotFound()->assertSee('Такой страницы нет');
    }

    public function test_contact_form_is_validated_on_server(): void
    {
        $this->from('/contacts')
            ->post('/contacts', ['name' => 'A', 'email' => 'not-email'])
            ->assertRedirect('/contacts')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message', 'agreement']);

        $this->assertDatabaseCount('feedback_messages', 0);
    }

    public function test_contact_form_errors_and_old_input_are_shown(): void
    {
        $this->followingRedirects()
            ->from('/contacts')
            ->post('/contacts', ['name' => 'Иван', 'email' => 'bad'])
            ->assertSee('value="Иван"', false)
            ->assertSee('field__error', false)
            ->assertSee('Проверьте правильность заполнения формы.');
    }

    public function test_contact_form_saves_message(): void
    {
        $this->post('/contacts', [
            'name' => 'Иван Петров',
            'email' => 'IVAN@example.com',
            'phone' => '+375 29 123-45-67',
            'subject' => FeedbackMessage::SUBJECTS[0],
            'message' => 'Хочу на пробную тренировку вечером.',
            'agreement' => '1',
        ])->assertRedirect('/contacts')->assertSessionHas('status');

        $this->assertDatabaseHas('feedback_messages', ['email' => 'ivan@example.com', 'user_id' => null]);
    }

    public function test_subject_is_preselected_from_query(): void
    {
        $this->get('/contacts?subject=Покупка абонемента')
            ->assertSee('<option value="Покупка абонемента" selected>', false);
    }

    public function test_user_can_register_and_gets_to_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'Анна',
            'email' => 'anna@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->get('/dashboard')->assertOk()->assertSee('Анна')->assertSee('Заявок пока нет.');
    }

    public function test_user_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'user@example.com', 'password' => 'password']);

        $this->post('/login', ['email' => 'user@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'user@example.com', 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/gallery/create')->assertRedirect('/login');
    }

    public function test_logged_in_user_cannot_open_login_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/dashboard');
    }

    public function test_regular_user_cannot_add_photos(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->get('/gallery')->assertDontSee('+ Добавить фото');
        $this->get('/gallery/create')->assertForbidden()->assertSee('только администратор');
        $this->post('/gallery', [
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
        $this->actingAs($user)->get('/gallery')->assertSee('+ Добавить фото');

        $response = $this->actingAs($user)->post('/gallery', [
            'category' => 'gym',
            'title' => 'Мой рекорд',
            'image' => UploadedFile::fake()->image('record.jpg'),
        ]);

        $photo = Photo::first();
        $response->assertRedirect("/gallery/{$photo->id}");
        Storage::disk('public')->assertExists($photo->image_path);
        $this->assertSame($user->id, $photo->user_id);
    }

    public function test_only_owner_or_admin_can_delete_photo(): void
    {
        Storage::fake('public');
        $photo = Photo::factory()->for(User::factory())->create(['image_path' => 'photos/a.jpg']);

        $this->actingAs(User::factory()->create())
            ->get("/gallery/{$photo->id}")
            ->assertDontSee('Удалить</button>', false);

        $this->delete("/gallery/{$photo->id}")->assertForbidden();

        $this->actingAs($photo->user)
            ->get("/gallery/{$photo->id}")
            ->assertSee('Удалить</button>', false);

        $this->delete("/gallery/{$photo->id}")->assertRedirect('/gallery');
        $this->assertModelMissing($photo);
    }

    public function test_theme_switches_and_is_remembered_in_cookie(): void
    {
        $this->from('/about')->post('/theme')
            ->assertRedirect('/about')
            ->assertCookie('theme', 'dark');

        $this->withCookie('theme', 'dark')
            ->get('/about')
            ->assertSee('<html lang="ru" data-theme="dark">', false);

        $this->withCookie('theme', 'dark')->post('/theme')->assertCookie('theme', 'light');
        $this->withCookie('theme', 'neon')->get('/')->assertSee('data-theme="light"', false);
    }

    public function test_admin_panel_is_closed_for_guests_and_users(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertForbidden()->assertSee('Доступ только для администратора.');
        $this->get('/admin/photos')->assertForbidden();
        $this->get('/dashboard')->assertDontSee('Админ-панель');
    }

    public function test_admin_sees_stats_and_filters_feedback(): void
    {
        FeedbackMessage::factory()->create(['name' => 'Новый Клиент', 'is_processed' => false]);
        FeedbackMessage::factory()->create(['name' => 'Старый Клиент', 'is_processed' => true]);

        $this->actingAs(User::factory()->admin()->create());

        $this->get('/dashboard')->assertSee('Админ-панель');

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Новых заявок')
            ->assertSee('Новый Клиент')
            ->assertSee('Старый Клиент');

        $this->get('/admin?status=new')->assertSee('Новый Клиент')->assertDontSee('Старый Клиент');
        $this->get('/admin?status=processed')->assertSee('Старый Клиент')->assertDontSee('Новый Клиент');
    }

    public function test_admin_can_process_and_delete_feedback(): void
    {
        $message = FeedbackMessage::factory()->create(['is_processed' => false]);
        $this->actingAs(User::factory()->admin()->create());

        $this->from('/admin')->patch("/admin/feedback/{$message->id}")
            ->assertRedirect('/admin')
            ->assertSessionHas('status');
        $this->assertTrue($message->fresh()->is_processed);

        $this->from('/admin')->patch("/admin/feedback/{$message->id}");
        $this->assertFalse($message->fresh()->is_processed);

        $this->from('/admin')->delete("/admin/feedback/{$message->id}")->assertRedirect('/admin');
        $this->assertModelMissing($message);
    }

    public function test_regular_user_cannot_process_feedback(): void
    {
        $message = FeedbackMessage::factory()->create(['is_processed' => false]);

        $this->actingAs(User::factory()->create())
            ->patch("/admin/feedback/{$message->id}")
            ->assertForbidden();

        $this->assertFalse($message->fresh()->is_processed);
    }

    public function test_admin_sees_and_deletes_photos(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('gym.jpg')->store('photos', 'public');
        $photo = Photo::factory()->create(['title' => 'Зал утром', 'image_path' => $path]);

        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin/photos')->assertOk()->assertSee('Зал утром');

        $this->from('/admin/photos')->delete("/admin/photos/{$photo->id}")->assertRedirect('/admin/photos');
        $this->assertModelMissing($photo);
        Storage::disk('public')->assertMissing($path);
    }
}

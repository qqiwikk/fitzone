<?php

namespace Tests\Feature;

use App\Models\Membership;
use App\Models\Plan;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PlanSeeder::class);
    }

    private function plan(string $slug = 'unlimited'): Plan
    {
        return Plan::where('slug', $slug)->firstOrFail();
    }

    public function test_prices_page_lists_plans_from_database(): void
    {
        $this->get('/prices')
            ->assertOk()
            ->assertSeeInOrder(['Дневной', '59 BYN', 'Безлимит', '89 BYN', 'Премиум', '149 BYN'])
            ->assertSee('/prices/unlimited/buy');
    }

    public function test_guest_must_log_in_to_buy(): void
    {
        $this->get('/prices/unlimited/buy')->assertRedirect('/login');
        $this->post('/prices/unlimited/buy')->assertRedirect('/login');
        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_checkout_page_shows_plan_and_price(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/prices/premium/buy')
            ->assertOk()
            ->assertSee('Премиум')
            ->assertSee('Оформить за 149 BYN')
            ->assertSee('value="'.today()->toDateString().'"', false);

        $this->get('/prices/unknown/buy')->assertNotFound();
    }

    public function test_user_buys_membership(): void
    {
        $user = User::factory()->create();
        $start = today()->addDays(3);

        $this->actingAs($user)->post('/prices/unlimited/buy', [
            'starts_on' => $start->toDateString(),
            'rules' => '1',
        ])->assertRedirect('/dashboard')->assertSessionHas('status');

        $membership = $user->memberships()->first();
        $this->assertSame($this->plan()->id, $membership->plan_id);
        $this->assertSame(89, $membership->price);
        $this->assertSame(Membership::PENDING, $membership->status);
        $this->assertTrue($membership->starts_on->isSameDay($start));
        $this->assertTrue($membership->ends_on->isSameDay($start->copy()->addDays(29)));

        $this->get('/dashboard')
            ->assertSee('Мой абонемент')
            ->assertSee('Безлимит')
            ->assertSee('Ждёт оплаты')
            ->assertSee('Оплатите 89 BYN на ресепшене');
    }

    public function test_purchase_form_is_validated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from('/prices/day/buy')->post('/prices/day/buy', [
            'starts_on' => today()->subDay()->toDateString(),
        ])->assertRedirect('/prices/day/buy')->assertSessionHasErrors(['starts_on', 'rules']);

        $this->post('/prices/day/buy', [
            'starts_on' => today()->addDays(61)->toDateString(),
            'rules' => '1',
        ])->assertSessionHasErrors('starts_on');

        $this->assertDatabaseCount('memberships', 0);
    }

    public function test_second_unpaid_membership_is_not_allowed(): void
    {
        $user = User::factory()->create();
        Membership::factory()->for($user)->create(['plan_id' => $this->plan('day')->id]);

        $this->actingAs($user)->get('/prices/premium/buy')->assertSee('ждёт оплаты');

        $this->post('/prices/premium/buy', [
            'starts_on' => today()->addDays(30)->toDateString(),
            'rules' => '1',
        ])->assertRedirect('/dashboard')->assertSessionHasErrors('membership');

        $this->assertSame(1, $user->memberships()->count());
    }

    public function test_renewal_starts_after_current_membership(): void
    {
        $user = User::factory()->create();
        Membership::factory()->paid()->for($user)->create([
            'plan_id' => $this->plan()->id,
            'starts_on' => today()->subDays(10),
            'ends_on' => today()->addDays(19),
        ]);

        $this->actingAs($user)->post('/prices/premium/buy', [
            'starts_on' => today()->addDays(5)->toDateString(),
            'rules' => '1',
        ])->assertSessionHasErrors('starts_on');

        $this->post('/prices/premium/buy', [
            'starts_on' => today()->addDays(20)->toDateString(),
            'rules' => '1',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertSee('Действует')->assertSee('20');
    }

    public function test_user_can_cancel_only_own_unpaid_membership(): void
    {
        $user = User::factory()->create();
        $own = Membership::factory()->for($user)->create(['plan_id' => $this->plan()->id]);
        $foreign = Membership::factory()->create(['plan_id' => $this->plan()->id]);
        $paid = Membership::factory()->paid()->for($user)->create(['plan_id' => $this->plan()->id]);

        $this->actingAs($user);
        $this->delete("/memberships/{$foreign->id}")->assertForbidden();
        $this->delete("/memberships/{$paid->id}")->assertForbidden();

        $this->delete("/memberships/{$own->id}")->assertRedirect('/dashboard');
        $this->assertSame(Membership::CANCELLED, $own->fresh()->status);
    }

    public function test_admin_confirms_payment(): void
    {
        $membership = Membership::factory()->create(['plan_id' => $this->plan()->id]);

        $this->actingAs(User::factory()->create())
            ->patch("/admin/memberships/{$membership->id}/pay")
            ->assertForbidden();

        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin/memberships?status=pending')
            ->assertOk()
            ->assertSee($membership->user->email)
            ->assertSee('Абонементов ждут оплаты');

        $this->from('/admin/memberships')
            ->patch("/admin/memberships/{$membership->id}/pay")
            ->assertRedirect('/admin/memberships');

        $membership->refresh();
        $this->assertSame(Membership::ACTIVE, $membership->status);
        $this->assertNotNull($membership->paid_at);

        $this->patch("/admin/memberships/{$membership->id}/pay")->assertForbidden();
    }

    public function test_admin_cancels_membership(): void
    {
        $membership = Membership::factory()->paid()->create(['plan_id' => $this->plan()->id]);
        $this->actingAs(User::factory()->admin()->create());

        $this->from('/admin/memberships')->patch("/admin/memberships/{$membership->id}/cancel");

        $this->assertSame(Membership::CANCELLED, $membership->fresh()->status);
        $this->get('/admin/memberships?status=cancelled')->assertSee('Отменён');
    }
}

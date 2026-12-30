<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use App\Support\Jalali;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndCookPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_customer_cannot_reach_panels(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->loginAs('customer');
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('cook.dashboard'))->assertRedirect(route('become-cook'));
        $this->get(route('courier.dashboard'))->assertRedirect(route('become-courier'));
    }

    public function test_every_admin_page_renders_for_admin(): void
    {
        $this->seedForAdmin();
        $this->loginAs('admin');

        foreach (['admin.dashboard', 'admin.users.index', 'admin.cooks.index', 'admin.couriers.index', 'admin.dishes.index', 'admin.orders.index', 'admin.categories.index', 'admin.cities.index', 'admin.coupons.index', 'admin.posts.index', 'admin.posts.create', 'admin.banners.index', 'admin.reviews.index', 'admin.reports.index', 'admin.payouts.index', 'admin.tickets.index', 'admin.settings.edit', 'admin.audits.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('admin.cooks.show', 1))->assertOk();
        $this->get(route('admin.orders.show', 1))->assertOk();
        $ticket = Ticket::query()->create(['number' => 'T-1', 'user_id' => 1, 'subject' => 'مشکل', 'status' => 'open']);
        $this->get(route('admin.tickets.show', $ticket))->assertOk();
        $this->get(route('admin.posts.edit', 1))->assertOk();
    }

    public function test_cook_panel_pages_and_permissions(): void
    {
        $this->seedForAdmin();
        $cookUser = User::query()->find(2);
        $this->actingAs($cookUser);

        foreach (['cook.dashboard', 'cook.dishes.index', 'cook.dishes.create', 'cook.menu.index', 'cook.menu.create', 'cook.orders.index', 'cook.orders.show', 'cook.profile.edit', 'cook.payouts.index', 'cook.reviews.index'] as $route) {
            $args = $route === 'cook.orders.show' ? [1] : [];
            $this->get(route($route, ...$args))->assertOk();
        }

        // create a dish -> pending approval
        $this->post(route('cook.dishes.store'), ['name' => 'فسنجان', 'category_id' => 1, 'description' => 'غلیظ', 'price' => 165000, 'is_active' => 1])->assertRedirect();
        $this->assertDatabaseHas('dishes', ['name' => 'فسنجان', 'status' => 'pending']);

        // publish a menu item for tomorrow and it is visible on explore
        $dish = $cookUser->cookProfile->dishes()->first();
        $this->post(route('cook.menu.store'), ['dish_id' => $dish->id, 'serve_date' => now()->addDay()->toDateString(), 'ready_from' => '13:00', 'ready_until' => '16:00', 'portions_total' => 3, 'price' => $dish->price])->assertRedirect();
        $this->assertDatabaseHas('menu_items', ['dish_id' => $dish->id, 'serve_date' => now()->addDay()->toDateString(), 'portions_total' => 3]);

        // a cook cannot act on another cook's order
        $other = $this->makeCookWithMenu();
        $order = Order::query()->first();
        $this->actingAs($other[0])->post(route('cook.orders.transition', $order), ['to' => 'accepted'])->assertForbidden();
    }

    public function test_admin_approves_pending_cook_and_courier_and_moderates_dish(): void
    {
        City::query()->create(['name' => 'تهران']);
        $applicant = $this->loginAs('customer');
        $this->post(route('become-cook.store'), [
            'kitchen_name' => 'آشپزخانه کاوه', 'bio' => str_repeat('خوشپز و با تجربه ', 4), 'city_id' => 1,
            'address' => 'تهران', 'national_id' => '0012345678', 'sheba' => 'IR120500170000001234567890',
        ])->assertRedirect(route('cook.pending'));
        $this->assertDatabaseHas('cook_profiles', ['kitchen_name' => 'آشپزخانه کاوه', 'status' => 'pending']);
        $this->get(route('cook.dashboard'))->assertRedirect(route('cook.pending'));

        $this->loginAs('admin');
        $this->post(route('admin.cooks.approve', 1))->assertSessionHas('success');
        $this->assertDatabaseHas('cook_profiles', ['id' => 1, 'status' => 'approved']);
        $this->assertTrue($applicant->fresh()->hasRole('cook'));

        $this->post(route('admin.cooks.suspend', 1), ['reason' => 'بهداشت'])->assertSessionHas('info');
        $this->assertDatabaseHas('cook_profiles', ['id' => 1, 'status' => 'suspended']);

        // courier
        $this->loginAs('customer', ['mobile' => '09120000098']);
        $this->post(route('become-courier.store'), ['vehicle_type' => 'bicycle', 'national_id' => '0098765432', 'city_id' => 1])->assertRedirect();
        $this->loginAs('admin');
        $this->post(route('admin.couriers.approve', 1))->assertSessionHas('success');
        $this->assertDatabaseHas('courier_profiles', ['id' => 1, 'status' => 'approved']);
    }

    public function test_wallet_topup_via_sandbox_gateway(): void
    {
        $user = $this->loginAs('customer');
        $this->post(route('wallet.topup'), ['amount' => 100000])->assertRedirect();
        $payment = Payment::query()->firstOrFail();
        $this->get(route('payments.show', $payment))->assertOk();
        $this->post(route('payments.simulate', $payment), ['result' => 'fail'])->assertRedirect(route('wallet.index'));
        $this->assertSame(0, $user->fresh()->wallet_balance);
        $this->post(route('payments.simulate', $payment), ['result' => 'success'])->assertStatus(404); // no longer pending

        $this->post(route('wallet.topup'), ['amount' => '۱۱۰۰۰۰'])->assertRedirect();
        $payment = Payment::query()->latest('id')->first();
        $this->post(route('payments.simulate', $payment), ['result' => 'success'])->assertRedirect(route('wallet.index'));
        $this->assertSame(110000, $user->fresh()->wallet_balance);
    }

    public function test_recurring_menu_is_published_for_matching_weekday(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();
        $template = $menu->replicate()->fill(['is_recurring' => true, 'repeat_days' => [Jalali::dayIndex(today())], 'portions_sold' => 0]);
        $template->save();
        $this->travelTo(today()->setTime(0, 6));
        $this->artisan('menu:maintain')->assertSuccessful();
        $this->assertSame(2, MenuItem::query()->where('is_recurring', false)->whereDate('serve_date', today())->count());
    }

    public function test_auto_cancel_and_auto_complete_commands(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();
        $customer = $this->loginAs('customer', ['wallet_balance' => 1000000]);
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]);
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'wallet']]);
        $order = Order::query()->first();

        $this->travel(31)->minutes();
        $this->artisan('orders:auto-cancel')->assertSuccessful();
        $this->assertSame('cancelled', $order->fresh()->status);

        $menu->refresh();
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]);
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'cash']]);
        $order = Order::query()->latest('id')->first();
        $order->update(['status' => 'delivered', 'delivered_at' => now()->subHours(13)]);
        $this->artisan('orders:auto-complete')->assertSuccessful();
        $this->assertSame('completed', $order->fresh()->status);
    }

    private function seedForAdmin(): void
    {
        $this->seed(DatabaseSeeder::class);
    }
}

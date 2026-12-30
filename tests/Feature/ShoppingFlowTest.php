<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Services\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cart_merges_and_wallet_pickup_order_flow(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();

        // guest adds to cart
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 2])->assertRedirect();
        $this->get(route('cart.index'))->assertOk()->assertSee('قورمه‌سبزی');

        $customer = $this->loginAs('customer', ['wallet_balance' => 500000]);
        // add directly as the signed-in user
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 2])->assertRedirect();

        $this->get(route('checkout.index'))->assertOk()->assertSee('قورمه‌سبزی');
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'wallet'], 'note' => 'گرم لطفاً'])
            ->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('pending', $order->status);
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame(370000, $order->total);
        $this->assertSame(0, $order->delivery_fee);
        $this->assertSame(370000 - (int) round(370000 * 0.12), $order->cook_payout);
        $this->assertSame(500000 - 370000, $customer->fresh()->wallet_balance);
        $this->assertSame(2, $menu->fresh()->portions_sold);
        $this->assertDatabaseCount('wallet_transactions', 1);
        $this->assertSame(0, $customer->fresh()->cartItems()->count());

        // customer cannot confirm yet
        $this->post(route('orders.confirm', $order))->assertSessionHas('error');

        $this->actingAs($cookUser)->post(route('cook.orders.transition', $order), ['to' => 'accepted'])->assertRedirect();
        $this->post(route('cook.orders.transition', $order), ['to' => 'preparing'])->assertRedirect();
        $this->post(route('cook.orders.transition', $order), ['to' => 'ready'])->assertRedirect();
        $this->post(route('cook.orders.transition', $order), ['to' => 'completed'])->assertRedirect();
        $this->assertSame('completed', $order->fresh()->status);
        $this->assertSame(37, $customer->fresh()->loyalty_points); // 370000 / 10000

        // review
        $this->actingAs($customer)->post(route('reviews.store', $order), ['rating' => 5, 'food_rating' => 5, 'comment' => 'عالی بود'])
            ->assertRedirect();
        $this->assertDatabaseHas('reviews', ['order_id' => $order->id, 'rating' => 5]);
        $this->assertTrue($order->fresh()->is_rated);
        $this->assertEquals(5.0, (float) $cook->fresh()->rating_avg);

        // points convert to wallet credit: 37 points < 100 step -> error
        $this->post(route('wallet.convert'))->assertSessionHas('error');
        $customer->update(['loyalty_points' => 150]);
        $this->post(route('wallet.convert'))->assertSessionHas('success');
        $this->assertSame(500000 - 370000 + 15000, $customer->fresh()->wallet_balance);
        $this->assertSame(50, $customer->fresh()->loyalty_points);
    }

    public function test_courier_delivery_with_online_payment_and_cancel_refund(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu(['lat' => 35.70, 'lng' => 51.38]);
        $customer = $this->loginAs('customer');
        $address = Address::query()->create(['user_id' => $customer->id, 'recipient_name' => 'سارا', 'recipient_mobile' => '09120000010', 'city_id' => null, 'address' => 'تهران، خیابان تست', 'lat' => 35.72, 'lng' => 51.40, 'is_default' => true]);
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]);

        // missing address is rejected for courier mode
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'courier'], 'methods' => [$cook->id => 'online']])
            ->assertSessionHasErrors('address_id');

        $this->post(route('checkout.store'), ['address_id' => $address->id, 'modes' => [$cook->id => 'courier'], 'methods' => [$cook->id => 'online']])
            ->assertRedirect();
        $payment = Payment::query()->firstOrFail();
        $order = Order::query()->firstOrFail();
        $this->assertSame(185000 + 30000 + 15000, $payment->amount); // base 30000 + 3 km × 5000 (distance ≈ 2.9 km, rounded)
        $this->assertSame('unpaid', $order->payment_status);

        // cook cannot accept an unpaid online order? (allowed but flagged) – the sandbox gateway completes payment
        $this->post(route('payments.simulate', $payment), ['result' => 'success', 'card' => '6037997100004821'])->assertRedirect(route('orders.show', $order));
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('4821', substr($payment->fresh()->card_pan, -4));

        $this->actingAs($cookUser)->post(route('cook.orders.transition', $order), ['to' => 'accepted']);
        $this->post(route('cook.orders.transition', $order), ['to' => 'ready']);

        // courier must be on duty and approved
        $courier = $this->loginAs('courier');
        $courier->courierProfile()->create(['vehicle_type' => 'motorcycle', 'status' => 'approved', 'is_on_duty' => true, 'city_id' => $cook->city_id]);
        $this->post(route('courier.orders.accept', $order))->assertRedirect(route('courier.orders.show', $order));
        $this->assertSame($courier->id, $order->fresh()->courier_id);
        $this->post(route('courier.orders.transition', $order), ['to' => 'on_the_way']);
        $this->post(route('courier.orders.transition', $order), ['to' => 'delivered']);
        $this->assertSame('delivered', $order->fresh()->status);

        // cancel after delivery is impossible
        $this->actingAs($customer)->post(route('orders.cancel', $order))->assertSessionHas('error');
    }

    public function test_cancel_paid_order_refunds_wallet_and_restores_portions(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();
        $customer = $this->loginAs('customer', ['wallet_balance' => 300000]);
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]);
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'wallet']]);
        $order = Order::query()->firstOrFail();
        $this->assertSame(1, $menu->fresh()->portions_sold);

        $this->post(route('orders.cancel', $order), ['reason' => 'بیرون رفتم'])->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('refunded', $order->fresh()->payment_status);
        $this->assertSame(300000, $customer->fresh()->wallet_balance);
        $this->assertSame(0, $menu->fresh()->portions_sold);
        $this->assertDatabaseCount('wallet_transactions', 2);
    }

    public function test_coupon_applies_and_rejects_invalid_usage(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();
        Coupon::query()->create(['code' => 'YALDA', 'type' => 'percent', 'value' => 20, 'min_order' => 100000, 'max_discount' => 50000, 'per_user_limit' => 1, 'is_active' => true]);
        $customer = $this->loginAs('customer', ['wallet_balance' => 1000000]);
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]); // 185000 → 20% = 37000

        $this->post(route('checkout.store'), ['coupon' => 'WRONG', 'modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'wallet']])->assertSessionHasErrors('coupon');
        $this->post(route('checkout.store'), ['coupon' => 'yalda', 'modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'wallet']])->assertRedirect();
        $order = Order::query()->firstOrFail();
        $this->assertSame(37000, $order->discount);
        $this->assertSame(148000, $order->total);
        $this->assertSame(1, Coupon::query()->first()->used_count);
    }

    public function test_portions_cannot_be_oversold(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();
        $menu->update(['portions_total' => 1]);
        $customer = $this->loginAs('customer', ['wallet_balance' => 1000000]);
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]);
        $this->post(route('cart.update'), ['cart_item_id' => CartItem::query()->first()->id, 'qty' => 2]);
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'wallet']])->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_admin_disabling_a_payment_method_removes_it_from_checkout(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();
        $admin = $this->loginAs('admin');
        $this->put(route('admin.settings.update'), $this->settingsPayload(['payment_methods' => ['cash']]))->assertSessionHas('success');
        $this->assertSame(['cash'], Settings::enabledPaymentMethods());
        $this->assertSame(['cash'], $cook->fresh()->allowedPaymentMethods());

        $customer = $this->loginAs('customer', ['wallet_balance' => 1000000]);
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]);
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'wallet']])->assertSessionHasErrors('methods');
        $this->post(route('checkout.store'), ['modes' => [$cook->id => 'pickup'], 'methods' => [$cook->id => 'cash']])->assertRedirect();
        $this->assertDatabaseHas('orders', ['payment_method' => 'cash']);
    }

    public function test_courier_mode_disabled_globally_is_rejected(): void
    {
        [$cookUser, $cook, $menu] = $this->makeCookWithMenu();
        $this->loginAs('admin');
        $this->put(route('admin.settings.update'), $this->settingsPayload(['delivery_modes' => ['pickup']]))->assertSessionHas('success');
        $customer = $this->loginAs('customer', ['wallet_balance' => 1000000]);
        Address::query()->create(['user_id' => $customer->id, 'recipient_name' => 'س', 'recipient_mobile' => '09120000010', 'address' => 'آدرس']);
        $this->post(route('cart.add'), ['menu_item_id' => $menu->id, 'qty' => 1]);
        $this->post(route('checkout.store'), ['address_id' => 1, 'modes' => [$cook->id => 'courier'], 'methods' => [$cook->id => 'cash']])->assertSessionHasErrors('modes');
    }

    private function settingsPayload(array $override = []): array
    {
        return array_merge([
            'commission_rate' => 12, 'payment_methods' => ['cash', 'wallet', 'online'], 'delivery_modes' => ['pickup', 'courier'],
            'delivery_base_fee' => 35000, 'delivery_per_km_fee' => 5000, 'free_delivery_min' => 400000, 'max_delivery_distance_km' => 12,
            'order_auto_cancel_minutes' => 30, 'menu_max_days_ahead' => 7, 'loyalty_point_per_toman' => 10000, 'points_credit_step' => 100,
            'points_credit_value' => 15000, 'auto_complete_hours' => 12, 'support_phone' => '123', 'support_email' => 'a@b.ir',
        ], $override);
    }
}

<?php

namespace Tests;

use App\Models\City;
use App\Models\CookProfile;
use App\Models\Dish;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Queue;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        config(['services.otp.dev_show' => true]);
    }

    /** Create a user with the given role, log in as them and return the user. */
    protected function loginAs(string $role, array $attributes = []): User
    {
        $attributes['mobile'] ??= '0912000'.str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        $user = User::factory()->create(array_merge(['name' => 'کاربر آزمایشی', 'password' => 'password'], $attributes));
        $user->assignRole($role);
        $this->actingAs($user);

        return $user;
    }

    /** Build an approved cook with one orderable dish for today. @return array{0: User, 1: CookProfile, 2: MenuItem} */
    protected function makeCookWithMenu(array $cookAttributes = []): array
    {
        City::query()->firstOrCreate(['name' => 'تهران'], ['province' => 'تهران']);
        $user = User::factory()->create(['name' => 'مریم']);
        $profile = CookProfile::query()->create($cookAttributes + [
            'user_id' => $user->id, 'kitchen_name' => 'آشپزخانهٔ مریم', 'slug' => 'maryam-'.uniqid(), 'status' => 'approved', 'is_open' => true,
            'delivery_modes' => ['pickup', 'courier'], 'payment_methods' => ['cash', 'wallet', 'online'], 'delivery_fee' => 30000, 'bio' => 'خوش‌پز',
        ]);
        $user->assignRole('cook');
        $dish = Dish::query()->create(['cook_id' => $profile->id, 'name' => 'قورمه‌سبزی', 'slug' => 'ghormeh-'.uniqid(), 'description' => 'خوشمزه', 'images' => [], 'price' => 185000, 'status' => 'approved', 'is_active' => true]);
        $menu = MenuItem::query()->create(['cook_id' => $profile->id, 'dish_id' => $dish->id, 'serve_date' => today(), 'ready_from' => '00:00', 'ready_until' => '23:59', 'portions_total' => 3, 'price' => 185000, 'status' => 'available']);

        return [$user, $profile, $menu];
    }
}

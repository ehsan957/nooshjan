<?php

namespace Tests\Feature;

use App\Models\CookProfile;
use App\Models\Dish;
use App\Models\MenuItem;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $user = User::factory()->create(['name' => 'مریم']);
        $profile = CookProfile::query()->create([
            'user_id' => $user->id, 'kitchen_name' => 'آشپزخانهٔ مریم', 'slug' => 'maryam', 'status' => 'approved', 'is_open' => true,
            'delivery_modes' => ['pickup', 'courier'], 'payment_methods' => ['cash', 'wallet', 'online'], 'bio' => 'خوش‌پز',
        ]);
        $dish = Dish::query()->create(['cook_id' => $profile->id, 'name' => 'قورمه‌سبزی', 'slug' => 'ghormeh', 'description' => 'خوشمزه', 'images' => [], 'price' => 185000, 'status' => 'approved', 'is_active' => true]);
        $menu = MenuItem::query()->create(['cook_id' => $profile->id, 'dish_id' => $dish->id, 'serve_date' => today(), 'ready_from' => '13:00', 'ready_until' => '23:59', 'portions_total' => 3, 'price' => 185000, 'status' => 'available']);
        $post = Post::query()->create(['type' => 'recipe', 'title' => 'دستور', 'slug' => 'dastoor', 'status' => 'published', 'published_at' => now()->subDay(), 'author_id' => $user->id, 'body' => '<p>متن</p>']);

        foreach (['/', '/explore', '/dishes/ghormeh', '/cooks/maryam', '/posts', '/posts/dastoor', '/pages/about', '/login', '/register', '/login/code', '/cart'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')->assertSee('قورمه‌سبزی')->assertSee('آشپزخانهٔ مریم');
        $this->get('/explore?q=قورمه')->assertOk()->assertSee('قورمه‌سبزی');
        $this->get('/explore?when=tomorrow')->assertOk()->assertDontSee('قورمه‌سبزی');
        $this->get('/dishes/ghormeh')->assertSee('۳ پرس باقی‌مانده');
        $this->get('/pages/unknown')->assertNotFound();
    }
}

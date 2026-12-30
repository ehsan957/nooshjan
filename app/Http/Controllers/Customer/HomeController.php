<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\CookProfile;
use App\Models\Dish;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $hero = Banner::query()->live('hero')->get();
        $promos = Banner::query()->live('promo')->get();

        $visibleCook = fn ($q) => $q->visible();
        $todaysMenu = MenuItem::query()->live()->today()
            ->with(['dish.category', 'cook.user', 'cook.city'])
            ->whereHas('cook', $visibleCook)
            ->orderBy('ready_from')->take(8)->get();

        // Late in the day most lunch windows are over: top the section up with tomorrow's offerings.
        if ($todaysMenu->count() < 8) {
            $upcoming = MenuItem::query()->live()->whereDate('serve_date', '>', today()->toDateString())
                ->whereNotIn('id', $todaysMenu->modelKeys())
                ->with(['dish.category', 'cook.user', 'cook.city'])
                ->whereHas('cook', $visibleCook)
                ->orderBy('serve_date')->orderBy('ready_from')->take(8 - $todaysMenu->count())->get();
            $todaysMenu = $todaysMenu->concat($upcoming);
        }

        $cooks = CookProfile::query()->visible()->withCount(['dishes' => fn ($q) => $q->approved()])
            ->with('city')->orderByDesc('rating_avg')->orderByDesc('orders_count')->take(6)->get();

        $categories = Category::query()->active()->withCount(['dishes' => fn ($q) => $q->visible()])->get();

        $posts = Post::query()->published()->ofType('recipe')->with('author')->latest('published_at')->take(3)->get();

        $stats = [
            'cooks' => CookProfile::query()->approved()->count(),
            'dishes' => Dish::query()->approved()->count(),
            'orders' => Order::query()->where('status', 'completed')->count(),
        ];

        return view('home.welcome', compact('hero', 'promos', 'todaysMenu', 'cooks', 'categories', 'posts', 'stats'));
    }
}

<?php

namespace App\Http\Controllers\Cook;

use App\Services\PayoutService;

class DashboardController extends CookBaseController
{
    public function index()
    {
        $cook = $this->cook();
        $todayOrders = $cook->orders()->today()->with(['user', 'items'])->latest('id')->get();
        $pending = $todayOrders->where('status', 'pending');

        $stats = [
            'pending' => $cook->orders()->where('status', 'pending')->count(),
            'active' => $cook->orders()->active()->count(),
            'today_count' => $todayOrders->whereIn('status', ['accepted', 'preparing', 'ready', 'on_the_way', 'delivered', 'completed'])->count(),
            'today_revenue' => $todayOrders->whereIn('status', ['accepted', 'preparing', 'ready', 'on_the_way', 'delivered', 'completed'])->sum('cook_payout'),
            'month_revenue' => $cook->orders()->whereIn('status', ['delivered', 'completed'])->whereMonth('created_at', now()->month)->sum('cook_payout'),
            'rating' => $cook->rating_avg,
            'followers' => $cook->followers_count,
        ];

        $menu = $cook->menuItems()->today()->with('dish')->orderBy('ready_from')->get();
        $reviews = $cook->reviews()->approved()->with('user')->latest()->take(3)->get();
        $balance = app(PayoutService::class)->balanceFor($cook);

        return view('cook.dashboard', compact('cook', 'stats', 'todayOrders', 'pending', 'menu', 'reviews', 'balance'));
    }
}

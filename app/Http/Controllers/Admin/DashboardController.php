<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CookProfile;
use App\Models\CourierProfile;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Report;
use App\Models\Ticket;
use App\Models\User;
use App\Support\Jalali;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            'users' => User::query()->whereHas('roles', fn ($q) => $q->where('code', 'customer'))->count(),
            'cooks' => CookProfile::query()->approved()->count(),
            'orders_today' => Order::query()->today()->count(),
            'sales_today' => (int) Order::query()->today()->whereIn('status', ['delivered', 'completed', 'on_the_way', 'ready'])->sum('total'),
            'commission_month' => (int) Order::query()->whereMonth('created_at', now()->month)->whereIn('status', ['delivered', 'completed'])->sum('commission'),
            'pending_cooks' => CookProfile::query()->where('status', 'pending')->count(),
            'pending_dishes' => Dish::query()->where('status', 'pending')->count(),
            'pending_payouts' => Payout::query()->pending()->count(),
            'open_tickets' => Ticket::query()->where('status', 'open')->count(),
            'open_reports' => Report::query()->where('status', 'open')->count(),
            'on_duty_couriers' => CourierProfile::query()->where('is_on_duty', true)->where('status', 'approved')->count(),
        ];

        // Sales & orders for the last 14 days
        $rows = Order::query()->selectRaw("DATE(created_at) as d, SUM(CASE WHEN status IN ('delivered','completed','on_the_way','ready') THEN total ELSE 0 END) as revenue, COUNT(*) as cnt")
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())->groupBy('d')->orderBy('d')->get()->keyBy('d');

        $labels = [];
        $revenue = [];
        $counts = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->toDateString();
            $labels[] = Jalali::format($day, 'j F');
            $revenue[] = (int) ($rows[$key]->revenue ?? 0);
            $counts[] = (int) ($rows[$key]->cnt ?? 0);
        }

        $byStatus = Order::query()->selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');

        $topDishes = Dish::query()->orderByDesc('sales_count')->take(5)->get(['name', 'sales_count', 'cook_id'])->map(fn ($d) => ['label' => $d->name, 'value' => $d->sales_count]);
        $topCooks = CookProfile::query()->orderByDesc('orders_count')->take(5)->get(['kitchen_name', 'orders_count'])->map(fn ($c) => ['label' => $c->kitchen_name, 'value' => $c->orders_count]);

        $recentOrders = Order::query()->with(['cook', 'user'])->latest('id')->take(8)->get();
        $pendingCooks = CookProfile::query()->where('status', 'pending')->with('user')->latest()->take(5)->get();
        $pendingDishes = Dish::query()->where('status', 'pending')->with('cook')->latest()->take(5)->get();

        return view('admin.dashboard', compact('kpis', 'labels', 'revenue', 'counts', 'byStatus', 'topDishes', 'topCooks', 'recentOrders', 'pendingCooks', 'pendingDishes'));
    }
}

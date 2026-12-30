@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="داشبورد مدیریت" subtitle="مرور کلی وضعیت سامانه، سفارش‌ها و درخواست‌های در انتظار بررسی.">
        <a href="{{ route('admin.settings.edit') }}" class="btn btn-secondary"><x-icon name="cog-6-tooth" class="h-5 w-5" /> تنظیمات سامانه</a>
    </x-ui.page-header>

    @if ($kpis['pending_cooks'] || $kpis['pending_dishes'] || $kpis['open_reports'])
        <div class="mb-6 flex flex-wrap gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <x-icon name="exclamation-triangle" class="h-5 w-5" />
            @if ($kpis['pending_cooks'])<a href="{{ route('admin.cooks.index', ['status' => 'pending']) }}" class="link">{{ fa_num($kpis['pending_cooks']) }} درخواست آشپز</a>@endif
            @if ($kpis['pending_dishes'])<a href="{{ route('admin.dishes.index', ['status' => 'pending']) }}" class="link">{{ fa_num($kpis['pending_dishes']) }} غذا در انتظار تأیید</a>@endif
            @if ($kpis['open_reports'])<a href="{{ route('admin.reports.index') }}" class="link">{{ fa_num($kpis['open_reports']) }} گزارش بررسی‌نشده</a>@endif
            @if ($kpis['pending_payouts'])<a href="{{ route('admin.payouts.index', ['status' => 'pending']) }}" class="link">{{ fa_num($kpis['pending_payouts']) }} درخواست تسویه</a>@endif
            @if ($kpis['open_tickets'])<a href="{{ route('admin.tickets.index', ['status' => 'open']) }}" class="link">{{ fa_num($kpis['open_tickets']) }} تیکت باز</a>@endif
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="سفارش‌های امروز" :value="fa_num($kpis['orders_today'])" icon="receipt-percent" />
        <x-ui.stat label="فروش امروز" :value="fa_price($kpis['sales_today'])" icon="banknotes" color="herb" />
        <x-ui.stat label="کارمزد این ماه" :value="fa_price($kpis['commission_month'])" icon="receipt-percent" color="gold" />
        <x-ui.stat label="مشتریان" :value="fa_num($kpis['users'])" icon="users" />
        <x-ui.stat label="آشپزخانه‌های تأییدشده" :value="fa_num($kpis['cooks'])" icon="fire" color="amber" />
        <x-ui.stat label="پیک‌های حاضر به کار" :value="fa_num($kpis['on_duty_couriers'])" icon="truck" color="sky" />
        <x-ui.stat label="درخواست‌های تسویه" :value="fa_num($kpis['pending_payouts'])" icon="wallet" color="rose" />
        <x-ui.stat label="تیکت‌های باز" :value="fa_num($kpis['open_tickets'])" icon="chat-bubble-left-right" color="sky" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-5 xl:col-span-2">
            <h3 class="font-bold">فروش ۱۴ روز اخیر (تومان)</h3>
            <div class="mt-3 h-64"><canvas data-chart="line" data-money="1" data-labels="{{ json_encode($labels, JSON_UNESCAPED_UNICODE) }}" data-datasets="{{ json_encode([['label' => 'فروش', 'data' => $revenue, 'borderColor' => '#f0570f', 'backgroundColor' => 'rgba(240,87,15,0.12)', 'fill' => true, 'tension' => 0.35, 'pointRadius' => 2]], JSON_UNESCAPED_UNICODE) }}"></canvas></div>
        </div>
        <div class="card p-5">
            <h3 class="font-bold">سفارش‌ها بر اساس وضعیت</h3>
            <div class="mt-3 h-64"><canvas data-chart="doughnut" data-labels="{{ json_encode(array_map(fn ($s) => \App\Enums\OrderStatus::from($s)->shortLabel(), array_keys($byStatus->all())), JSON_UNESCAPED_UNICODE) }}" data-datasets="{{ json_encode([['data' => array_values($byStatus->all()), 'backgroundColor' => ['#f59e0b', '#0ea5e9', '#6366f1', '#8b5cf6', '#14b8a6', '#22c55e', '#15803d', '#ef4444', '#f43f5e'], 'borderWidth' => 0]], JSON_UNESCAPED_UNICODE) }}"></canvas></div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-5">
            <h3 class="font-bold">پرفروش‌ترین غذاها</h3>
            <ul class="mt-3 space-y-2 text-sm">
                @foreach ($topDishes as $row)
                    <li class="flex justify-between"><span class="line-clamp-1">{{ $row['label'] }}</span><span class="font-bold">{{ fa_num($row['value']) }}</span></li>
                @endforeach
            </ul>
        </div>
        <div class="card p-5">
            <h3 class="font-bold">پرمشغله‌ترین آشپزخانه‌ها</h3>
            <ul class="mt-3 space-y-2 text-sm">
                @foreach ($topCooks as $row)
                    <li class="flex justify-between"><span class="line-clamp-1">{{ $row['label'] }}</span><span class="font-bold">{{ fa_num($row['value']) }}</span></li>
                @endforeach
            </ul>
        </div>
        <div class="card p-5">
            <h3 class="font-bold">در انتظار تأیید</h3>
            @if ($pendingCooks->isEmpty() && $pendingDishes->isEmpty())
                <p class="mt-3 text-sm text-ink-500">همه‌چیز بررسی شده است.</p>
            @endif
            @foreach ($pendingCooks as $cook)
                <a href="{{ route('admin.cooks.show', $cook) }}" class="mt-2 flex items-center justify-between rounded-xl bg-sand-50 p-3 text-sm hover:bg-sand-100"><span class="flex items-center gap-2"><x-icon name="fire" class="h-4 w-4 text-brand-600" /> {{ $cook->kitchen_name }}</span><span class="text-xs text-ink-500">{{ $cook->user?->name }}</span></a>
            @endforeach
            @foreach ($pendingDishes as $dish)
                <a href="{{ route('admin.dishes.index', ['status' => 'pending']) }}" class="mt-2 flex items-center justify-between rounded-xl bg-sand-50 p-3 text-sm hover:bg-sand-100"><span class="flex items-center gap-2"><x-icon name="square-3-stack-3d" class="h-4 w-4 text-brand-600" /> {{ $dish->name }}</span><span class="text-xs text-ink-500">{{ $dish->cook?->kitchen_name }}</span></a>
            @endforeach
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between border-b border-sand-100 px-5 py-3"><h3 class="font-bold">آخرین سفارش‌ها</h3><a href="{{ route('admin.orders.index') }}" class="link text-xs">همه</a></div>
        <table class="table-base">
            <thead><tr><th>سفارش</th><th>مشتری</th><th>آشپزخانه</th><th>مبلغ</th><th>وضعیت</th></tr></thead>
            <tbody>
                @foreach ($recentOrders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs" dir="ltr">{{ fa_digits($order->number) }}</a><div class="text-xs text-ink-500">{{ fa_datetime($order->created_at) }}</div></td>
                        <td class="text-sm">{{ $order->user?->name }}</td>
                        <td class="text-sm">{{ $order->cook?->kitchen_name }}</td>
                        <td class="text-sm font-bold">{{ fa_price($order->total) }}</td>
                        <td><x-ui.status :status="$order->status" :label="$order->statusLabel()" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header title="سلام، {{ auth()->user()->name }}" subtitle="{{ $cook->is_open ? 'آشپزخانهٔ شما فعال است و سفارش می‌گیرد.' : 'آشپزخانه موقتاً بسته است؛ سفارش جدیدی ثبت نمی‌شود.' }}">
        <a href="{{ route('cook.menu.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-5 w-5" /> گذاشتن غذای جدید</a>
    </x-ui.page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat label="در انتظار تأیید" :value="fa_num($stats['pending'])" icon="clock" color="amber" />
        <x-ui.stat label="سفارش‌های در جریان" :value="fa_num($stats['active'])" icon="fire" />
        <x-ui.stat label="سفارش امروز" :value="fa_num($stats['today_count'])" icon="receipt-percent" color="herb" />
        <x-ui.stat label="درآمد امروز" :value="fa_price($stats['today_revenue'])" icon="banknotes" color="gold" />
    </div>

    @if ($pending->isNotEmpty())
        <div class="mt-6 rounded-2xl border-2 border-amber-300 bg-amber-50 p-4">
            <h2 class="flex items-center gap-2 font-bold text-amber-900"><x-icon name="bell-alert" class="h-5 w-5" /> {{ fa_num($pending->count()) }} سفارش در انتظار تأیید شماست</h2>
            <div class="mt-3 space-y-2">
                @foreach ($pending as $order)
                    <div class="flex flex-wrap items-center gap-3 rounded-xl bg-white p-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold">{{ $order->items->pluck('name')->implode('، ') }} <span class="text-ink-500 font-normal">({{ fa_num($order->quantity()) }} پرس)</span></p>
                            <p class="text-xs text-ink-500">{{ $order->number }} · {{ $order->user?->name }} · {{ delivery_mode_label($order->delivery_mode) }} · {{ payment_method_label($order->payment_method) }}@if ($order->payment_status === 'unpaid' && $order->payment_method === 'online') · <span class="text-rose-600">پرداخت نشده</span>@endif</p>
                        </div>
                        <span class="font-bold text-sm">{{ fa_price($order->total) }}</span>
                        <div class="flex gap-2">
                            <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="accepted" /><button class="btn btn-success btn-sm"><x-icon name="check" class="h-4 w-4" /> قبول</button></form>
                            <a href="{{ route('cook.orders.show', $order) }}" class="btn btn-secondary btn-sm">جزئیات</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-sand-100 px-5 py-3">
                <h2 class="font-bold">سفارش‌های امروز</h2>
                <a href="{{ route('cook.orders.index', ['tab' => 'today']) }}" class="link text-xs">همه</a>
            </div>
            @if ($todayOrders->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-ink-500">امروز هنوز سفارشی ندارید.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead><tr><th>سفارش</th><th>مشتری</th><th>روش</th><th>مبلغ</th><th>وضعیت</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($todayOrders as $order)
                                <tr>
                                    <td><span dir="ltr" class="font-mono text-xs">{{ fa_digits($order->number) }}</span><div class="text-xs text-ink-500">{{ fa_time($order->created_at) }} · {{ fa_num($order->quantity()) }} پرس</div></td>
                                    <td class="text-sm">{{ $order->user?->name }}</td>
                                    <td class="text-xs">{{ delivery_mode_label($order->delivery_mode) }}<div class="text-ink-500">{{ payment_method_label($order->payment_method) }}</div></td>
                                    <td class="font-bold text-sm">{{ fa_price($order->total) }}</td>
                                    <td><x-ui.status :status="$order->status" :label="$order->statusLabel()" /></td>
                                    <td><a href="{{ route('cook.orders.show', $order) }}" class="btn btn-ghost btn-sm">باز کردن</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-sand-100 px-5 py-3">
                <h2 class="font-bold">منوی امروز</h2>
                <a href="{{ route('cook.menu.index') }}" class="link text-xs">مدیریت منو</a>
            </div>
            @if ($menu->isEmpty())
                <div class="px-5 py-8 text-center text-sm text-ink-500">برای امروز پرس‌هایی ثبت نکرده‌اید.<br /><a href="{{ route('cook.menu.create') }}" class="btn btn-primary btn-sm mt-3">گذاشتن غذا برای امروز</a></div>
            @else
                <ul class="divide-y divide-sand-100">
                    @foreach ($menu as $item)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <img src="{{ $item->imageUrl() }}" alt="" class="h-12 w-12 rounded-lg object-cover" />
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold">{{ $item->dish?->name }}</p>
                                <p class="text-xs text-ink-500">{{ $item->windowLabel() }} · {{ fa_price($item->effectivePrice()) }}</p>
                            </div>
                            <div class="text-end text-xs">
                                <span class="font-bold {{ $item->remaining() ? 'text-herb-600' : 'text-rose-600' }}">{{ fa_num($item->remaining()) }}</span>
                                <span class="text-ink-500">/ {{ fa_num($item->portions_total) }} پرس</span>
                                <div class="mt-1"><x-ui.status :status="$item->status" :label="['available' => 'قابل سفارش', 'sold_out' => 'تمام شد', 'hidden' => 'پنهان', 'ended' => 'پایان یافته'][$item->status] ?? $item->status" /></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-5">
            <h2 class="font-bold">امروز</h2>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-ink-600">درآمد این ماه</dt><dd class="font-bold">{{ fa_price($stats['month_revenue']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-600">مانده قابل تسویه</dt><dd class="font-bold text-herb-700">{{ fa_price($balance['balance']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-600">امتیاز آشپزخانه</dt><dd class="font-bold"><x-ui.rating :value="$stats['rating']" :count="$cook->rating_count" /></dd></div>
                <div class="flex justify-between"><dt class="text-ink-600">دنبال‌کننده</dt><dd class="font-bold">{{ fa_num($stats['followers']) }}</dd></div>
            </dl>
            <a href="{{ route('cook.payouts.index') }}" class="btn btn-secondary btn-block mt-4">تسویهٔ حساب</a>
        </div>
        <div class="card p-5 xl:col-span-2">
            <div class="flex items-center justify-between"><h2 class="font-bold">آخرین نظرات</h2><a href="{{ route('cook.reviews.index') }}" class="link text-xs">همه</a></div>
            @if ($reviews->isEmpty())
                <p class="mt-3 text-sm text-ink-500">هنوز نظری دریافت نکرده‌اید.</p>
            @else
                <ul class="mt-3 space-y-3">
                    @foreach ($reviews as $review)
                        <li class="rounded-xl bg-sand-50 p-3">
                            <div class="flex items-center justify-between text-xs"><span class="font-semibold">{{ $review->displayName() }}</span><span class="flex items-center gap-1 text-gold-600"><x-icon name="star-solid" class="h-3.5 w-3.5" />{{ fa_digits($review->rating) }}</span></div>
                            <p class="mt-1 text-sm leading-6 text-ink-700">{{ $review->comment ?: 'بدون متن' }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection

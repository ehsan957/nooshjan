@extends('layouts.dashboard', ['role' => 'courier'])
@section('dashboard-content')
    <x-ui.page-header :title="'مأموریت ' . fa_digits($order->number)" :subtitle="delivery_mode_label($order->delivery_mode) . ' · ' . payment_method_label($order->payment_method)">
        <a href="{{ route('courier.dashboard') }}" class="btn btn-secondary btn-sm">بازگشت</a>
    </x-ui.page-header>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-6">
            <div class="card p-5">
                <h3 class="font-bold">مسیر</h3>
                <ol class="mt-4 space-y-5">
                    <li class="flex gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">۱</span>
                        <div>
                            <p class="text-xs text-ink-500">دریافت از</p>
                            <p class="font-bold">{{ $order->cook?->kitchen_name }}</p>
                            <p class="text-sm text-ink-600">{{ $order->cook?->address }} · {{ $order->cook?->city?->name }}</p>
                            <p class="text-xs text-ink-500">{{ $order->cook?->user?->name }} · <span dir="ltr">{{ fa_digits($order->cook?->user?->mobile) }}</span></p>
                            @if ($order->cook?->lat)<a href="https://www.google.com/maps/dir/?api=1&destination={{ $order->cook->lat }},{{ $order->cook->lng }}" target="_blank" rel="noopener" class="link text-xs">نمایش روی نقشه</a>@endif
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-herb-600 text-sm font-bold text-white">۲</span>
                        <div>
                            <p class="text-xs text-ink-500">تحویل به</p>
                            <p class="font-bold">{{ $order->recipient_name }}</p>
                            <p class="text-sm text-ink-600">{{ $order->address['address'] ?? '—' }}</p>
                            <p class="text-xs text-ink-500"><span dir="ltr">{{ fa_digits($order->recipient_mobile) }}</span>@if (! empty($order->address['lat'])) · <a href="https://www.google.com/maps/dir/?api=1&destination={{ $order->address['lat'] }},{{ $order->address['lng'] }}" target="_blank" rel="noopener" class="link">نمایش روی نقشه</a>@endif</p>
                        </div>
                    </li>
                </ol>
            </div>

            <div class="card overflow-hidden">
                <h3 class="border-b border-sand-100 px-5 py-3 font-bold">سبد سفارش</h3>
                <ul class="divide-y divide-sand-100">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-3 px-5 py-3 text-sm">
                            <img src="{{ $item->imageUrl() }}" alt="" class="h-12 w-12 rounded-lg object-cover" />
                            <span class="flex-1">{{ $item->qty }} × {{ $item->name }}</span>
                        </li>
                    @endforeach
                </ul>
                @if ($order->note)<p class="border-t border-sand-100 px-5 py-3 text-xs text-amber-900">یادداشت: {{ $order->note }}</p>@endif
            </div>
        </div>

        <div class="space-y-5">
            <div class="card p-5">
                <h3 class="font-bold">اطلاعات پرداخت</h3>
                @if ($order->payment_method === 'cash')
                    <div class="mt-3 rounded-2xl bg-amber-50 p-4 text-sm text-amber-900"><strong>{{ fa_price($order->total) }}</strong> نقدی از مشتری دریافت کنید. این مبلغ شامل هزینهٔ ارسال شماست.</div>
                @else
                    <div class="mt-3 rounded-2xl bg-herb-50 p-4 text-sm text-herb-900">پرداخت آنلاین انجام شده است؛ نیازی به دریافت وجه نیست.</div>
                @endif
                <dl class="mt-3 space-y-1 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-600">هزینهٔ ارسال (سهم شما)</dt><dd class="font-bold text-herb-700">{{ fa_price($order->delivery_fee) }}</dd></div>
                </dl>
            </div>
            <div class="card p-5">
                <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                <div class="mt-4 space-y-2">
                    @if ($order->status === 'ready')
                        <form method="post" action="{{ route('courier.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="on_the_way" /><button class="btn btn-primary btn-lg btn-block">تحویل گرفتم؛ راه افتادم</button></form>
                    @elseif ($order->status === 'on_the_way')
                        <form method="post" action="{{ route('courier.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="delivered" /><button class="btn btn-success btn-lg btn-block">به مشتری تحویل دادم</button></form>
                    @elseif (in_array($order->status, ['accepted', 'preparing']))
                        <p class="text-sm text-ink-500">غذا هنوز آماده نشده است. پس از آماده‌شدن، اعلان می‌گیرید.</p>
                    @else
                        <p class="text-sm text-ink-500">این مأموریت به پایان رسیده است.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

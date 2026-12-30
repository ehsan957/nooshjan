@extends('layouts.dashboard', ['role' => 'courier'])
@section('dashboard-content')
    <x-ui.page-header title="سلام، {{ auth()->user()->name }}" :subtitle="$profile->is_on_duty ? 'حاضر به کار هستید.' : 'برای دیدن مأموریت‌های جدید، وضعیت خود را روشن کنید.'">
        <form method="post" action="{{ route('courier.duty') }}" x-data="geolocate">
            @csrf
            <input type="hidden" name="lat" data-lat value="{{ $profile->lat }}" />
            <input type="hidden" name="lng" data-lng value="{{ $profile->lng }}" />
            <button type="button" class="btn btn-secondary btn-sm" @click="busy = true; locate(); setTimeout(() => $el.form.requestSubmit(), 1500)" :disabled="busy"><x-icon name="map-pin" class="h-4 w-4" /> به‌روزرسانی موقعیت</button>
            <button type="submit" class="btn {{ $profile->is_on_duty ? 'btn-danger' : 'btn-success' }}"><x-icon name="{{ $profile->is_on_duty ? 'pause' : 'play' }}" class="h-5 w-5" /> {{ $profile->is_on_duty ? 'پایان کار' : 'شروع کار' }}</button>
        </form>
    </x-ui.page-header>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-ui.stat label="مأموریت‌های فعال" :value="fa_num($missions->count())" icon="truck" />
        <x-ui.stat label="تحویل‌های امروز" :value="fa_num($today)" icon="check-circle" color="herb" />
        <x-ui.stat label="امتیاز" :value="fa_digits(number_format($profile->rating_avg, 1))" icon="star" color="gold" :hint="fa_num($profile->deliveries_count) . ' تحویل تاکنون'" />
    </div>

    <h2 class="mb-3 mt-8 text-lg font-bold">مأموریت‌های من</h2>
    @if ($missions->isEmpty())
        <x-ui.empty icon="truck" title="مأموریت فعالی ندارید" text="از فهرست «مأموریت‌های در دسترس» یکی را انتخاب کنید." />
    @else
        <div class="space-y-3">
            @foreach ($missions as $order)
                <div class="card flex flex-wrap items-center gap-3 p-4">
                    <div class="min-w-0 flex-1">
                        <p class="font-bold">{{ $order->cook?->kitchen_name }} <span class="font-normal text-ink-500">→ {{ $order->address['address'] ?? '' }}</span></p>
                        <p class="text-xs text-ink-500"><span dir="ltr">{{ fa_digits($order->number) }}</span> · {{ $order->recipient_name }} · {{ fa_num($order->quantity()) }} پرس · {{ payment_method_label($order->payment_method) }}@if ($order->payment_method === 'cash') · <span class="text-amber-700">دریافت {{ fa_price($order->total) }}</span>@endif</p>
                    </div>
                    <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                    <div class="flex gap-2">
                        @if ($order->status === 'ready')
                            <form method="post" action="{{ route('courier.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="on_the_way" /><button class="btn btn-primary btn-sm">تحویل گرفتم، در مسیرم</button></form>
                        @elseif ($order->status === 'on_the_way')
                            <form method="post" action="{{ route('courier.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="delivered" /><button class="btn btn-success btn-sm">تحویل دادم</button></form>
                        @endif
                        <a href="{{ route('courier.orders.show', $order) }}" class="btn btn-secondary btn-sm">جزئیات و مسیر</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <h2 class="mb-3 mt-8 text-lg font-bold">مأموریت‌های در دسترس</h2>
    @if (! $profile->is_on_duty)
        <div class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-900">برای پذیرش مأموریت باید وضعیت «حاضر به کار» را روشن کنید.</div>
    @elseif ($available->isEmpty())
        <x-ui.empty icon="map-pin" title="فعلاً مأموریت در دسترسی نیست" text="وقتی سفارشی آمادهٔ ارسال شود، اینجا نمایش داده می‌شود." />
    @else
        <div class="space-y-3">
            @foreach ($available as $order)
                <div class="card flex flex-wrap items-center gap-3 p-4">
                    <div class="min-w-0 flex-1">
                        <p class="font-bold">{{ $order->cook?->kitchen_name }} <span class="font-normal text-ink-500">→ {{ $order->address['address'] ?? '' }}</span></p>
                        <p class="text-xs text-ink-500">{{ fa_num($order->quantity()) }} پرس · {{ $order->ready_at ? 'آماده تا '.fa_time($order->ready_at) : '' }} · {{ payment_method_label($order->payment_method) }}@if ($order->payment_method === 'cash') · دریافت {{ fa_price($order->total) }}@endif · هزینهٔ ارسال: {{ fa_price($order->delivery_fee) }}</p>
                    </div>
                    <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                    <form method="post" action="{{ route('courier.orders.accept', $order) }}">@csrf<button class="btn btn-primary btn-sm">پذیرش مأموریت</button></form>
                </div>
            @endforeach
        </div>
    @endif
@endsection

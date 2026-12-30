@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header title="سفارش‌ها" subtitle="صفحه به‌طور خودکار با سفارش‌های جدید به‌روزرسانی می‌شود." />
    <x-ui.tabs :tabs="[
        ['label' => 'در انتظار تأیید', 'url' => route('cook.orders.index', ['tab' => 'pending']), 'active' => $tab === 'pending'],
        ['label' => 'در جریان', 'url' => route('cook.orders.index', ['tab' => 'active']), 'active' => $tab === 'active'],
        ['label' => 'امروز', 'url' => route('cook.orders.index', ['tab' => 'today']), 'active' => $tab === 'today'],
        ['label' => 'همه', 'url' => route('cook.orders.index', ['tab' => 'all']), 'active' => $tab === 'all'],
    ]" />

    <div class="mt-5 space-y-3" x-data="poll('{{ route('cook.orders.status') }}', 20, { reload: true })">
        @forelse ($orders as $order)
            <div class="card p-4">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="font-bold">{{ $order->items->pluck('name')->implode('، ') }} <span class="font-normal text-ink-500">({{ fa_num($order->quantity()) }} پرس)</span></p>
                        <p class="text-xs text-ink-500"><span dir="ltr">{{ fa_digits($order->number) }}</span> · {{ $order->user?->name }} · {{ fa_datetime($order->created_at) }} · {{ delivery_mode_label($order->delivery_mode) }}</p>
                    </div>
                    <div class="text-end text-sm">
                        <p class="font-extrabold">{{ fa_price($order->total) }}</p>
                        <p class="text-xs text-ink-500">{{ payment_method_label($order->payment_method) }}@if ($order->payment_status === 'unpaid' && $order->payment_method === 'online') · <span class="text-rose-600">پرداخت نشده</span>@endif</p>
                    </div>
                    <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                    <div class="flex gap-2">
                        @if ($order->status === 'pending')
                            <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="accepted" /><button class="btn btn-success btn-sm"><x-icon name="check" class="h-4 w-4" /> قبول</button></form>
                        @endif
                        @if (in_array($order->status, ['accepted', 'preparing']) && $order->payment_status !== 'unpaid')
                            @php($next = $order->status === 'accepted' ? ['preparing', 'شروع آماده‌سازی'] : ['ready', 'آماده شد'])
                            <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="{{ $next[0] }}" /><button class="btn btn-primary btn-sm">{{ $next[1] }}</button></form>
                        @endif
                        @if ($order->status === 'ready' && $order->isPickup())
                            <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="completed" /><button class="btn btn-primary btn-sm">تحویل داده شد</button></form>
                        @endif
                        <a href="{{ route('cook.orders.show', $order) }}" class="btn btn-secondary btn-sm">جزئیات</a>
                    </div>
                </div>
            </div>
        @empty
            <x-ui.empty icon="receipt-percent" title="سفارشی در این بخش نیست" />
        @endforelse
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
@endsection

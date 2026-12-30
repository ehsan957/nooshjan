@extends('layouts.app')
@section('title', 'سفارش‌های من – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="سفارش‌های من" />
        <x-ui.tabs :tabs="[
            ['label' => 'همه', 'url' => route('orders.index'), 'active' => $tab === 'all'],
            ['label' => 'در جریان', 'url' => route('orders.index', ['status' => 'active']), 'active' => $tab === 'active'],
            ['label' => 'تحویل‌شده', 'url' => route('orders.index', ['status' => 'done']), 'active' => $tab === 'done'],
            ['label' => 'لغوشده', 'url' => route('orders.index', ['status' => 'cancelled']), 'active' => $tab === 'cancelled'],
        ]" />

        <div class="mt-5 space-y-4">
            @forelse ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="card block p-4 transition hover:shadow-lift sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $order->items->first()?->imageUrl() }}" alt="" class="h-14 w-14 rounded-xl object-cover" />
                            <div>
                                <p class="font-bold">{{ $order->items->pluck('name')->unique()->implode('، ') }}</p>
                                <p class="text-xs text-ink-500">{{ $order->number }} · {{ $order->cook?->kitchen_name }} · {{ fa_datetime($order->created_at) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                            <span class="font-extrabold">{{ fa_price($order->total) }}</span>
                            <x-icon name="chevron-left" class="h-5 w-5 text-ink-400" />
                        </div>
                    </div>
                    @if ($order->status === 'delivered')
                        <p class="mt-3 rounded-xl bg-herb-50 px-3 py-2 text-xs text-herb-800">سفارش تحویل شده است. دریافت را تأیید کنید و نظر خود را ثبت کنید.</p>
                    @endif
                </a>
            @empty
                <x-ui.empty icon="receipt-percent" title="سفارشی ثبت نشده" text="اولین غذای خانگی خود را سفارش دهید.">
                    <a href="{{ route('explore') }}" class="btn btn-primary">غذاهای امروز</a>
                </x-ui.empty>
            @endforelse
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
@endsection

@extends('layouts.dashboard', ['role' => 'courier'])
@section('dashboard-content')
    <x-ui.page-header title="مأموریت‌ها" />
    <h2 class="mb-3 font-bold">در جریان</h2>
    @if ($mine->isEmpty())<x-ui.empty icon="truck" title="مأموریت فعالی ندارید" /><a href="{{ route('courier.dashboard') }}" class="btn btn-secondary mt-3">برگشت به داشبورد</a>@else
        <div class="space-y-3">
            @foreach ($mine as $order)
                <div class="card flex flex-wrap items-center gap-3 p-4">
                    <div class="flex-1"><p class="font-bold">{{ $order->cook?->kitchen_name }} → {{ $order->address['address'] ?? '' }}</p><p class="text-xs text-ink-500"><span dir="ltr">{{ fa_digits($order->number) }}</span> · {{ fa_num($order->items->sum('qty')) }} پرس</p></div>
                    <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                    <a href="{{ route('courier.orders.show', $order) }}" class="btn btn-primary btn-sm">باز کردن</a>
                </div>
            @endforeach
        </div>
    @endif
    <h2 class="mb-3 mt-8 font-bold">تاریخچه</h2>
    <div class="card overflow-hidden">
        <table class="table-base">
            <thead><tr><th>سفارش</th><th>آشپزخانه</th><th>مشتری</th><th>مبلغ</th><th>وضعیت</th></tr></thead>
            <tbody>
                @forelse ($history as $order)
                    <tr>
                        <td><span dir="ltr" class="font-mono text-xs">{{ fa_digits($order->number) }}</span><div class="text-xs text-ink-500">{{ fa_datetime($order->delivered_at ?? $order->created_at) }}</div></td>
                        <td class="text-sm">{{ $order->cook?->kitchen_name }}</td>
                        <td class="text-sm">{{ $order->recipient_name }}</td>
                        <td class="text-sm font-bold">{{ fa_price($order->total) }}</td>
                        <td><x-ui.status :status="$order->status" :label="$order->statusLabel()" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-sm text-ink-500">هنوز مأموریتی انجام نداده‌اید.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $history->links() }}</div>
@endsection

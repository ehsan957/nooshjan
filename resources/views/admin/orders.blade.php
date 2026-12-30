@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="سفارش‌ها" :subtitle="fa_num($orders->total()) . ' سفارش'">
        <form method="get" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="شماره یا نام مشتری…" class="input w-52" />
            <select name="status" class="input w-36" onchange="this.form.submit()">
                <option value="">همهٔ وضعیت‌ها</option>
                @foreach (\App\Enums\OrderStatus::cases() as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->shortLabel() }}</option>@endforeach
            </select>
            <select name="payment" class="input w-32" onchange="this.form.submit()">
                <option value="">همهٔ پرداخت‌ها</option>
                @foreach (config('nooshjan.payment_methods') as $value => $m)<option value="{{ $value }}" @selected(request('payment') === $value)>{{ $m['short'] }}</option>@endforeach
            </select>
            <button class="btn btn-primary">فیلتر</button>
        </form>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>سفارش</th><th>مشتری</th><th>آشپزخانه</th><th>پیک</th><th>روش</th><th>مبلغ</th><th>وضعیت</th><th></th></tr></thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs" dir="ltr">{{ fa_digits($order->number) }}</a><div class="text-xs text-ink-500">{{ fa_datetime($order->created_at) }}</div></td>
                        <td class="text-sm">{{ $order->user?->name }}</td>
                        <td class="text-sm">{{ $order->cook?->kitchen_name }}</td>
                        <td class="text-sm">{{ $order->courier?->name ?? '—' }}</td>
                        <td class="text-xs">{{ delivery_mode_label($order->delivery_mode) }}<div class="text-ink-500">{{ payment_method_label($order->payment_method) }} · {{ ['paid' => 'پرداخت‌شده', 'unpaid' => 'پرداخت‌نشده', 'refunded' => 'بازگشت'][$order->payment_status] ?? $order->payment_status }}</div></td>
                        <td class="text-sm font-bold">{{ fa_price($order->total) }}<div class="text-xs font-normal text-ink-500">کارمزد {{ fa_price($order->commission) }}</div></td>
                        <td><x-ui.status :status="$order->status" :label="$order->statusLabel()" /></td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-ghost btn-sm">مدیریت</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $orders->links() }}</div>
    </div>
@endsection

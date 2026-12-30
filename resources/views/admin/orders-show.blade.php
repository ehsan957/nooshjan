@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header :title="'سفارش ' . fa_digits($order->number)" :subtitle="fa_datetime($order->created_at)">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
    </x-ui.page-header>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="card overflow-hidden">
                <ul class="divide-y divide-sand-100">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-3 px-5 py-3 text-sm"><img src="{{ $item->imageUrl() }}" alt="" class="h-12 w-12 rounded-lg object-cover" /><span class="flex-1">{{ $item->qty }} × {{ $item->name }}</span><span class="font-bold">{{ fa_price($item->total) }}</span></li>
                    @endforeach
                </ul>
                <dl class="grid gap-1 border-t border-sand-100 bg-sand-50/50 px-5 py-3 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-600">جمع اقلام</dt><dd>{{ fa_price($order->subtotal) }}</dd></div>
                    @if ($order->discount)<div class="flex justify-between"><dt class="text-ink-600">تخفیف ({{ $order->coupon_code }})</dt><dd>−{{ fa_price($order->discount) }}</dd></div>@endif
                    <div class="flex justify-between"><dt class="text-ink-600">هزینهٔ ارسال</dt><dd>{{ fa_price($order->delivery_fee) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink-600">کارمزد ({{ fa_num($order->commissionRate()) }}٪)</dt><dd>{{ fa_price($order->commission) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink-600">سهم آشپز</dt><dd>{{ fa_price($order->cook_payout) }}</dd></div>
                    <div class="flex justify-between font-extrabold"><dt>مبلغ کل</dt><dd>{{ fa_price($order->total) }}</dd></div>
                </dl>
            </div>
            <div class="card p-5">
                <h3 class="font-bold">طرف‌ها</h3>
                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-ink-500">مشتری</dt><dd>{{ $order->user?->name }} · <span dir="ltr">{{ fa_digits($order->recipient_mobile) }}</span></dd><dd class="text-ink-600">{{ $order->address['address'] ?? '' }}</dd></div>
                    <div><dt class="text-xs text-ink-500">آشپزخانه</dt><dd>{{ $order->cook?->kitchen_name }} · {{ $order->cook?->user?->name }}</dd><dd class="text-xs text-ink-500">پیک: {{ $order->courier?->name ?? '—' }}</dd></div>
                </dl>
                @if ($order->note)<p class="mt-3 rounded-xl bg-amber-50 p-3 text-xs text-amber-900">یادداشت: {{ $order->note }}</p>@endif
            </div>
            <div class="card p-5">
                <h3 class="font-bold">تاریخچه</h3>
                <ol class="mt-3 space-y-2 text-sm">
                    @foreach (array_reverse($order->history ?? []) as $e)<li class="flex gap-2"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-500"></span><span>{{ \App\Enums\OrderStatus::tryFrom($e['status'])?->label() ?? ['paid' => 'پرداخت شد', 'refunded' => 'بازگشت وجه', 'courier_assigned' => 'پیک تعیین شد', 'cash_collected' => 'وجه نقدی تسویه شد'][$e['status']] ?? $e['status'] }} <span class="text-ink-500">· {{ fa_datetime($e['at']) }} · {{ ['user' => 'کاربر', 'admin' => 'مدیر', 'system' => 'سامانه'][$e['by']] ?? $e['by'] }}@if (! empty($e['note'])) · {{ $e['note'] }}@endif</span></span></li>@endforeach
                </ol>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card p-5">
                <h3 class="font-bold">مدیریت سفارش</h3>
                <div class="mt-3 flex gap-2"><x-ui.status :status="$order->status" :label="$order->statusLabel()" /><span class="badge {{ $order->payment_status === 'paid' ? 'bg-herb-50 text-herb-700 ring-herb-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }}">{{ ['paid' => 'پرداخت‌شده', 'unpaid' => 'پرداخت‌نشده', 'refunded' => 'بازگشت وجه'][$order->payment_status] ?? $order->payment_status }}</span></div>
                <form method="post" action="{{ route('admin.orders.transition', $order) }}" class="mt-4 space-y-2">
                    @csrf
                    <select name="to" class="input" required>
                        <option value="">تغییر وضعیت به…</option>
                        @foreach (\App\Enums\OrderStatus::cases() as $s)@if ($order->statusEnum()->canTransitionTo($s))<option value="{{ $s->value }}">{{ $s->label() }}</option>@endif @endforeach
                    </select>
                    <input type="text" name="note" class="input" placeholder="یادداشت (الزامی برای لغو)" />
                    <button class="btn btn-primary btn-block btn-sm">اعمال</button>
                </form>
            </div>
            @if ($order->delivery_mode === 'courier' && ! $order->isCancelled() && ! $order->courier_id)
                <div class="card p-5">
                    <h3 class="font-bold">اختصاص پیک</h3>
                    <form method="post" action="{{ route('admin.orders.assign', $order) }}" class="mt-3 space-y-2">@csrf<select name="courier_id" class="input" required><option value="">— انتخاب پیک —</option>@foreach ($couriers as $courier)<option value="{{ $courier->id }}">{{ $courier->name }} ({{ $courier->courierProfile?->vehicleLabel() }}{{ $courier->courierProfile?->is_on_duty ? '، حاضر به کار' : '' }})</option>@endforeach</select><button class="btn btn-secondary btn-block btn-sm">اختصاص</button></form>
                </div>
            @endif
            @if ($order->payment_method === 'cash' && ! $order->cash_collected && ! $order->isCancelled())
                <form method="post" action="{{ route('admin.orders.cash', $order) }}" class="card p-5">@csrf<p class="text-sm font-bold">وجه نقدی</p><p class="hint">وقتی پیک/آشپز وجه را تحویل داد، ثبت کنید.</p><button class="btn btn-secondary btn-block mt-2 btn-sm">ثبت دریافت {{ fa_price($order->total) }}</button></form>
            @endif
            <a href="{{ route('admin.users.index', ['q' => $order->user?->mobile]) }}" class="btn btn-ghost btn-block btn-sm">پروفایل مشتری</a>
        </div>
    </div>
@endsection

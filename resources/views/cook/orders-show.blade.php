@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header :title="'سفارش ' . fa_digits($order->number)" :subtitle="fa_datetime($order->created_at) . ' · ' . delivery_mode_label($order->delivery_mode)">
        <a href="{{ route('cook.orders.index') }}" class="btn btn-secondary btn-sm">بازگشت به فهرست</a>
    </x-ui.page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sand-100 px-5 py-3">
                    <div class="flex items-center gap-2">
                        <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                        <span class="badge {{ $order->payment_status === 'paid' ? 'bg-herb-50 text-herb-700 ring-herb-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }}">{{ $order->payment_method === 'cash' ? 'نقدی هنگام تحویل' : ($order->payment_status === 'paid' ? 'پرداخت‌شده' : 'در انتظار پرداخت') }}</span>
                    </div>
                    <span class="text-lg font-extrabold">{{ fa_price($order->total) }}</span>
                </div>
                <ul class="divide-y divide-sand-100">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <img src="{{ $item->imageUrl() }}" alt="" class="h-14 w-14 rounded-xl object-cover" />
                            <div class="flex-1">
                                <p class="font-semibold">{{ $item->name }}</p>
                                <p class="text-xs text-ink-500">{{ fa_num($item->qty) }} پرس × {{ fa_price($item->price) }}@if ($item->note) · <span class="text-brand-700">{{ $item->note }}</span>@endif</p>
                            </div>
                            <span class="font-bold text-sm">{{ fa_price($item->total) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="grid gap-1 border-t border-sand-100 bg-sand-50/50 px-5 py-3 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-600">جمع اقلام</dt><dd>{{ fa_price($order->subtotal) }}</dd></div>
                    @if ($order->discount)<div class="flex justify-between text-herb-700"><dt>تخفیف</dt><dd>−{{ fa_price($order->discount) }}</dd></div>@endif
                    <div class="flex justify-between"><dt class="text-ink-600">کارمزد سامانه ({{ fa_num($order->commissionRate()) }}٪)</dt><dd>−{{ fa_price($order->commission) }}</dd></div>
                    <div class="flex justify-between font-extrabold text-herb-700"><dt>سهم شما</dt><dd>{{ fa_price($order->cook_payout) }}</dd></div>
                </dl>
            </div>

            <div class="card p-5">
                <h3 class="font-bold">مشتری و تحویل</h3>
                <div class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-ink-500">مشتری</p>
                        <p class="font-semibold">{{ $order->user?->name }}</p>
                        <p class="text-ink-600" dir="ltr">{{ fa_digits($order->recipient_mobile) }}</p>
                        @if ($order->note)<p class="mt-2 rounded-xl bg-amber-50 p-3 text-xs leading-5 text-amber-900">یادداشت مشتری: {{ $order->note }}</p>@endif
                    </div>
                    <div>
                        <p class="text-xs text-ink-500">{{ $order->isPickup() ? 'تحویل حضوری در' : 'ارسال به' }}</p>
                        <p class="leading-6">{{ $order->address['address'] ?? '—' }}</p>
                        <p class="text-xs text-ink-500">{{ $order->address['city'] ?? '' }}@if ($order->courier) · پیک: {{ $order->courier->name }}@endif</p>
                        <p class="mt-2 text-xs text-ink-500">زمان آماده‌شدن: <strong>{{ fa_time($order->ready_at) }}</strong></p>
                    </div>
                </div>
            </div>

            <div class="card p-5">
                <h3 class="font-bold">تاریخچه</h3>
                <ol class="mt-3 space-y-2 text-sm">
                    @foreach (array_reverse($order->history ?? []) as $e)
                        <li class="flex gap-2"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-500"></span><span><strong>{{ \App\Enums\OrderStatus::tryFrom($e['status'])?->shortLabel() ?? ['paid' => 'پرداخت شد', 'courier_assigned' => 'پیک تعیین شد', 'refunded' => 'بازگشت وجه'][$e['status']] ?? $e['status'] }}</strong> <span class="text-ink-500">· {{ fa_datetime($e['at']) }}@if (! empty($e['note'])) · {{ $e['note'] }}@endif</span></span></li>
                    @endforeach
                </ol>
            </div>
        </div>

        <aside class="space-y-4">
            @switch ($order->status)
                @case ('pending')
                    @if ($order->payment_status === 'unpaid' && $order->payment_method === 'online')
                        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">مشتری هنوز پرداخت نکرده است. تا انجام پرداخت، نیازی به آماده‌سازی نیست.</div>
                    @endif
                    <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="accepted" /><button class="btn btn-success btn-lg btn-block"><x-icon name="check" class="h-5 w-5" /> قبول سفارش</button></form>
                    <form method="post" action="{{ route('cook.orders.transition', $order) }}" class="card space-y-2 p-4">
                        @csrf<input type="hidden" name="to" value="rejected" />
                        <input type="text" name="note" class="input" placeholder="دلیل رد کردن (الزامی)" required />
                        <button class="btn btn-danger btn-block">رد کردن سفارش</button>
                    </form>
                    @break
                @case ('accepted')
                    <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="preparing" /><button class="btn btn-primary btn-lg btn-block"><x-icon name="fire" class="h-5 w-5" /> شروع آماده‌سازی</button></form>
                    <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="ready" /><button class="btn btn-secondary btn-block">خودم مستقیم آماده اعلام می‌کنم</button></form>
                    @include('cook.partials.cancel-form')
                    @break
                @case ('preparing')
                    <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="ready" /><button class="btn btn-primary btn-lg btn-block"><x-icon name="bell-alert" class="h-5 w-5" /> آمادهٔ تحویل است</button></form>
                    @include('cook.partials.cancel-form')
                    @break
                @case ('ready')
                    <div class="rounded-2xl bg-sky-50 p-4 text-sm leading-6 text-sky-900">
                        @if ($order->isPickup())
                            مشتری برای تحویل حضوری می‌آید. وقتی تحویل دادید، دکمهٔ زیر را بزنید.
                        @elseif ($order->courier)
                            پیک {{ $order->courier->name }} تعیین شده است. سبد را هنگام مراجعه تحویل دهید.
                        @else
                            در انتظار تعیین پیک هستیم. به‌محض تعیین، اعلان می‌گیرید.
                        @endif
                    </div>
                    @if ($order->isPickup())
                        <form method="post" action="{{ route('cook.orders.transition', $order) }}">@csrf<input type="hidden" name="to" value="completed" /><button class="btn btn-success btn-lg btn-block">تحویل داده شد</button></form>
                    @endif
                    @include('cook.partials.cancel-form')
                    @break
                @case ('on_the_way')
                    <div class="rounded-2xl bg-herb-50 p-4 text-sm text-herb-900">غذا تحویل پیک داده شده و در مسیر مشتری است.</div>
                    @break
                @default
                    <div class="rounded-2xl bg-sand-50 p-4 text-sm text-ink-600">این سفارش در وضعیت «{{ $order->statusLabel() }}» است و اقدامی لازم ندارد.</div>
            @endswitch
        </aside>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'پرداخت آنلاین – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-lg px-4 py-10 sm:px-6">
        @include('partials.flash')
        <div class="card overflow-hidden">
            <div class="bg-ink-900 px-6 py-5 text-white">
                <div class="flex items-center justify-between gap-2">
                    <span class="flex items-center gap-2 font-bold"><x-icon name="shield-check" class="h-5 w-5 text-herb-400" /> درگاه پرداخت امن</span>
                    <span class="badge bg-amber-400/20 text-amber-300 ring-0">حالت آزمایشی (Sandbox)</span>
                </div>
                <p class="mt-1 text-xs text-white/60">این صفحه شبیه‌ساز درگاه بانکی است؛ در محیط واقعی کاربر به درگاه زرین‌پال هدایت می‌شود.</p>
            </div>

            <div class="p-6">
                <p class="text-sm text-ink-600">{{ $isTopup ? 'شارژ کیف پول' : 'پرداخت سفارش' }}</p>
                @unless ($isTopup)
                    <ul class="mt-2 space-y-1 text-sm">
                        @foreach ($orders as $order)
                            <li class="flex justify-between"><span>{{ $order->number }} · {{ $order->cook?->kitchen_name }}</span><span>{{ fa_price($order->total) }}</span></li>
                        @endforeach
                    </ul>
                @endunless
                <div class="mt-4 flex items-end justify-between border-t border-sand-200 pt-4">
                    <span class="text-sm text-ink-600">مبلغ قابل پرداخت</span>
                    <span class="text-3xl font-black text-brand-700">{{ fa_price($payment->amount) }}</span>
                </div>

                <form method="post" action="{{ route('payments.simulate', $payment) }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="label" for="card">شمارهٔ کارت</label>
                        <input id="card" type="text" name="card" dir="ltr" class="input text-center font-mono tracking-widest" value="6037997100000000" />
                        <p class="hint">هر شمارهٔ ۱۶ رقمی در شبیه‌ساز پذیرفته می‌شود.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="submit" name="result" value="success" class="btn btn-success btn-lg">پرداخت موفق</button>
                        <button type="submit" name="result" value="fail" class="btn btn-secondary btn-lg">پرداخت ناموفق</button>
                    </div>
                </form>

                <a href="{{ $isTopup ? route('wallet.index') : route('orders.index') }}" class="mt-4 block text-center text-xs text-ink-500 hover:text-rose-600">انصراف از پرداخت</a>
            </div>
        </div>
    </div>
@endsection

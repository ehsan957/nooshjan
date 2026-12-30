@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header title="تسویهٔ حساب" subtitle="سهم شما از سفارش‌های تکمیل‌شده، منهای کارمزد سامانه.">
        @if ($balance['balance'] > 0)
            <form method="post" action="{{ route('cook.payouts.request') }}">@csrf<button class="btn btn-primary"><x-icon name="banknotes" class="h-5 w-5" /> درخواست تسویه</button></form>
        @endif
    </x-ui.page-header>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-ui.stat label="مانده قابل تسویه" :value="fa_price($balance['balance'])" icon="banknotes" color="herb" :hint="fa_num($balance['orders_count']) . ' سفارش تسویه‌نشده'" />
        <x-ui.stat label="دریافتی از پرداخت‌های آنلاین/کیف پول" :value="fa_price($balance['receivable'])" icon="credit-card" />
        <x-ui.stat label="کارمزد سفارش‌های نقدی (پرداختی به سامانه)" :value="fa_price($balance['commission_owed'])" icon="receipt-percent" color="rose" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <h3 class="border-b border-sand-100 px-5 py-3 font-bold">درخواست‌های تسویه</h3>
            @forelse ($payouts as $payout)
                <div class="flex items-center justify-between gap-3 border-b border-sand-100 px-5 py-3 text-sm">
                    <div>
                        <p class="font-bold">{{ fa_price($payout->amount) }}</p>
                        <p class="text-xs text-ink-500">{{ fa_datetime($payout->created_at) }} · {{ fa_num($payout->orders_count) }} سفارش @if ($payout->sheba)· شبا {{ fa_sheba($payout->sheba) }}@endif</p>
                        @if ($payout->note)<p class="text-xs text-ink-600">{{ $payout->note }}</p>@endif
                    </div>
                    <x-ui.status :status="$payout->status" :label="$payout->statusLabel()" />
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-ink-500">هنوز درخواست تسویه‌ای ثبت نکرده‌اید.</p>
            @endforelse
            <div class="px-5 py-3">{{ $payouts->links() }}</div>
        </div>

        <div class="card overflow-hidden">
            <h3 class="border-b border-sand-100 px-5 py-3 font-bold">سفارش‌های تسویه‌نشده</h3>
            <ul class="divide-y divide-sand-100 text-sm">
                @forelse ($settleable as $order)
                    <li class="flex items-center justify-between px-5 py-3">
                        <div><p class="font-semibold"><span dir="ltr">{{ fa_digits($order->number) }}</span> <span class="text-ink-500 font-normal">· {{ payment_method_label($order->payment_method) }}</span></p><p class="text-xs text-ink-500">{{ fa_datetime($order->completed_at ?? $order->delivered_at) }}</p></div>
                        <span class="font-bold {{ $order->payment_method === 'cash' ? 'text-rose-600' : 'text-herb-600' }}">{{ $order->payment_method === 'cash' ? '−'.fa_price($order->commission) : '+'.fa_price($order->cook_payout) }}</span>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-ink-500">همهٔ سفارش‌ها تسویه شده‌اند.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection

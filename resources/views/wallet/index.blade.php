@extends('layouts.app')
@section('title', 'کیف پول و امتیاز – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="کیف پول و امتیاز وفاداری" />

        <div class="grid gap-5 md:grid-cols-3">
            <div class="card relative overflow-hidden bg-gradient-to-l from-herb-700 to-herb-500 p-6 text-white md:col-span-2">
                <p class="text-sm text-white/80">موجودی کیف پول</p>
                <p class="mt-2 text-4xl font-black">{{ fa_price($user->wallet_balance) }}</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ([50000, 100000, 200000, 500000] as $amount)
                        <form method="post" action="{{ route('wallet.topup') }}">
                            @csrf
                            <input type="hidden" name="amount" value="{{ $amount }}" />
                            <button type="submit" class="btn border border-white/40 bg-white/15 text-white backdrop-blur hover:bg-white/25">{{ fa_price($amount) }}</button>
                        </form>
                    @endforeach
                </div>
                <form method="post" action="{{ route('wallet.topup') }}" class="mt-4 flex max-w-sm gap-2">
                    @csrf
                    <input type="number" name="amount" min="10000" step="10000" placeholder="مبلغ دلخواه (تومان)" class="input border-0 bg-white/95 text-ink-900" required />
                    <button type="submit" class="btn btn-dark">شارژ</button>
                </form>
                <p class="hint mt-3 text-white/70">شارژ از طریق درگاه امن انجام می‌شود و بلافاصله به حساب اضافه می‌شود.</p>
            </div>

            <div class="card p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold">امتیاز وفاداری</p>
                    <x-icon name="trophy" class="h-6 w-6 text-gold-500" />
                </div>
                <p class="mt-2 text-3xl font-black">{{ fa_num($user->loyalty_points) }} <span class="text-base font-semibold text-ink-500">امتیاز</span></p>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-sand-100">
                    <div class="h-full rounded-full bg-gold-500" style="width: {{ min(100, ($user->loyalty_points % setting('points_credit_step', 100)) / max(1, setting('points_credit_step', 100)) * 100) }}%"></div>
                </div>
                <p class="hint">با هر {{ fa_price(setting('loyalty_point_per_toman')) }} خرید، {{ fa_num(1) }} امتیاز می‌گیرید. هر {{ fa_num(setting('points_credit_step')) }} امتیاز = {{ fa_price(setting('points_credit_value')) }} اعتبار.</p>
                @if ($user->loyalty_points >= setting('points_credit_step'))
                    <form method="post" action="{{ route('wallet.convert') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-block mt-4">تبدیل امتیازها به اعتبار</button>
                    </form>
                @else
                    <p class="mt-4 text-center text-xs text-ink-500">تا تبدیل بعدی: {{ fa_num($nextLevelAt - $user->loyalty_points) }} امتیاز دیگر</p>
                @endif
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="card overflow-hidden">
                <h3 class="border-b border-sand-100 px-5 py-3 font-bold">تراکنش‌های کیف پول</h3>
                <ul class="divide-y divide-sand-100">
                    @forelse ($transactions as $tx)
                        <li class="flex items-center justify-between px-5 py-3 text-sm">
                            <div>
                                <p class="font-semibold">{{ $tx->typeLabel() }}@if ($tx->order) <span class="text-xs text-ink-500">({{ fa_digits($tx->order->number) }})</span>@endif</p>
                                <p class="text-xs text-ink-500">{{ fa_datetime($tx->created_at) }} · مانده: {{ fa_price($tx->balance_after) }}</p>
                            </div>
                            <span class="font-bold {{ $tx->amount >= 0 ? 'text-herb-600' : 'text-rose-600' }}">{{ $tx->amount >= 0 ? '+' : '−' }}{{ fa_price(abs($tx->amount)) }}</span>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-ink-500">هنوز تراکنشی ثبت نشده است.</li>
                    @endforelse
                </ul>
                <div class="px-5 py-3">{{ $transactions->links() }}</div>
            </div>

            <div class="card overflow-hidden">
                <h3 class="border-b border-sand-100 px-5 py-3 font-bold">شارژهای اخیر</h3>
                <ul class="divide-y divide-sand-100">
                    @forelse ($payments as $payment)
                        <li class="flex items-center justify-between px-5 py-3 text-sm">
                            <div>
                                <p class="font-semibold">{{ fa_price($payment->amount) }}</p>
                                <p class="text-xs text-ink-500">{{ fa_datetime($payment->created_at) }}@if ($payment->card_pan) · <span dir="ltr">{{ fa_digits($payment->card_pan) }}</span>@endif</p>
                            </div>
                            @if ($payment->isPending())
                                <a href="{{ route('payments.show', $payment) }}" class="btn btn-primary btn-sm">ادامهٔ پرداخت</a>
                            @else
                                <span class="badge {{ $payment->status === 'paid' ? 'bg-herb-50 text-herb-700 ring-herb-200' : 'bg-rose-50 text-rose-700 ring-rose-200' }}">{{ $payment->statusLabel() }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-ink-500">شارژی انجام نشده است.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

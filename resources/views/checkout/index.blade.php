@extends('layouts.app')
@section('title', 'تکمیل سفارش – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="تکمیل سفارش" subtitle="آدرس تحویل، روش پرداخت و تخفیف خود را انتخاب کنید." />

        <form method="post" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-[1fr_360px]">
            @csrf
            <div class="space-y-6">
                {{-- Address --}}
                <section class="card p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold">آدرس تحویل</h2>
                        <a href="{{ route('addresses.index') }}" class="link text-sm">مدیریت آدرس‌ها</a>
                    </div>
                    @if ($addresses->isEmpty())
                        <div class="mt-3 rounded-2xl border border-dashed border-sand-300 p-4 text-sm text-ink-600">
                            هنوز آدرسی ثبت نکرده‌اید. برای ارسال با پیک، <a href="{{ route('addresses.index') }}" class="link">یک آدرس اضافه کنید</a> یا تحویل حضوری انتخاب کنید.
                        </div>
                    @else
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach ($addresses as $address)
                                @php($checked = old('address_id') ? old('address_id') == $address->id : ($address->is_default || ($loop->first && ! $addresses->contains('is_default', true))))
                                <label class="cursor-pointer rounded-2xl border-2 p-4 transition has-checked:border-brand-600 has-checked:bg-brand-50/50 {{ $checked ? 'border-brand-600 bg-brand-50/50' : 'border-sand-200' }}">
                                    <input type="radio" name="address_id" value="{{ $address->id }}" class="sr-only" @checked($checked) required />
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold">{{ $address->label ?: 'آدرس' }}@if ($address->is_default) <span class="badge bg-brand-100 text-brand-800 ms-1">پیش‌فرض</span>@endif</span>
                                        <span class="text-xs text-ink-500">{{ $address->city?->name }}</span>
                                    </div>
                                    <p class="mt-1 text-sm leading-6 text-ink-600">{{ $address->address }}</p>
                                    <p class="mt-1 text-xs text-ink-500">{{ $address->recipient_name }} · {{ fa_digits($address->recipient_mobile) }}</p>
                                    @if ($address->lat)<span class="badge mt-1 bg-herb-50 text-herb-700 ring-herb-200">موقعیت ثبت شده</span>@endif
                                </label>
                            @endforeach
                        </div>
                    @endif
                    <x-ui.error for="address_id" />
                </section>

                {{-- Per cook: delivery mode + payment method --}}
                @foreach ($previews as $cookId => $p)
                    <section class="card p-5">
                        <div class="flex items-center gap-3">
                            <img src="{{ $p['cook']->logoUrl() }}" alt="" class="h-12 w-12 rounded-xl object-cover" />
                            <div class="flex-1">
                                <h2 class="font-bold"><a href="{{ route('cooks.show', $p['cook']) }}" class="hover:text-brand-700">{{ $p['cook']->kitchen_name }}</a></h2>
                                <p class="text-xs text-ink-500">{{ fa_num($p['lines']->sum('qty')) }} پرس · جمع {{ fa_price($p['subtotal']) }} · آماده {{ $p['lines']->first()->menuItem->windowLabel() }}</p>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <span class="label">روش تحویل</span>
                                <div class="space-y-2">
                                    @foreach ($p['cook']->allowedDeliveryModes() as $mode)
                                        @php($checked = old("modes.$cookId") ? old("modes.$cookId") === $mode : $loop->first)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border-2 p-3 transition has-checked:border-brand-600 has-checked:bg-brand-50/50 {{ $checked ? 'border-brand-600 bg-brand-50/50' : 'border-sand-200' }}">
                                            <input type="radio" name="modes[{{ $cookId }}]" value="{{ $mode }}" class="sr-only" @checked($checked) required />
                                            <x-icon name="{{ config('nooshjan.delivery_modes.'.$mode.'.icon') }}" class="h-6 w-6 text-brand-600" />
                                            <span class="flex-1 text-sm font-semibold">{{ config("nooshjan.delivery_modes.$mode.label") }}</span>
                                            <span class="text-xs text-ink-500">@if ($mode === 'courier'){{ $p['fee']['fee'] ? fa_price($p['fee']['fee']) : 'رایگان' }}@else{{ 'رایگان' }}@endif</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <span class="label">روش پرداخت</span>
                                <div class="space-y-2">
                                    @foreach ($p['cook']->allowedPaymentMethods() as $method)
                                        @php($checked = old("methods.$cookId") ? old("methods.$cookId") === $method : $loop->first)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border-2 p-3 transition has-checked:border-brand-600 has-checked:bg-brand-50/50 {{ $checked ? 'border-brand-600 bg-brand-50/50' : 'border-sand-200' }}">
                                            <input type="radio" name="methods[{{ $cookId }}]" value="{{ $method }}" class="sr-only" @checked($checked) required />
                                            <x-icon name="{{ config('nooshjan.payment_methods.'.$method.'.icon') }}" class="h-6 w-6 text-brand-600" />
                                            <span class="flex-1 text-sm font-semibold">{{ config("nooshjan.payment_methods.$method.label") }}</span>
                                            @if ($method === 'wallet')
                                                <span class="text-xs {{ auth()->user()->wallet_balance >= $p['subtotal'] ? 'text-herb-600' : 'text-rose-600' }}">{{ fa_price(auth()->user()->wallet_balance) }}</span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @if (! $p['fee']['allowed'])
                            <p class="error-text mt-3">{{ $p['fee']['reason'] }}</p>
                        @endif
                    </section>
                @endforeach

                <section class="card p-5">
                    <label class="label" for="note">یادداشت برای آشپزخانه (اختیاری)</label>
                    <textarea id="note" name="note" rows="2" class="input" placeholder="مثلاً: بدون پیاز، کمی زعفران بیشتر…">{{ old('note') }}</textarea>
                </section>
            </div>

            {{-- Summary --}}
            <aside class="h-fit lg:sticky lg:top-20">
                <div class="card p-5">
                    <h3 class="font-bold">صورتحساب</h3>
                    <input type="text" name="coupon" value="{{ $couponInput }}" class="input mt-3" placeholder="کد تخفیف" dir="ltr" />
                    <x-ui.error for="coupon" />
                    <x-ui.error for="cart" />
                    <x-ui.error for="modes" />
                    <x-ui.error for="methods" />
                    <dl class="mt-4 space-y-2 border-t border-sand-200 pt-4 text-sm">
                        <div class="flex justify-between"><dt class="text-ink-600">جمع اقلام</dt><dd class="font-semibold">{{ fa_price($subtotal) }}</dd></div>
                        @php($deliveryEstimate = $previews->sum(fn ($p) => in_array('courier', $p['cook']->allowedDeliveryModes()) && ! in_array('pickup', $p['cook']->allowedDeliveryModes()) ? $p['fee']['fee'] : 0))
                        @if ($deliveryEstimate)
                            <div class="flex justify-between text-ink-600"><dt>ارسال با پیک (تقریبی)</dt><dd>{{ fa_price($deliveryEstimate) }}</dd></div>
                        @endif
                        <div class="flex justify-between text-ink-500"><dt>تخفیف</dt><dd>پس از اعمال کد</dd></div>
                        <div class="flex justify-between border-t border-sand-200 pt-3 text-base font-extrabold"><span>مبلغ قابل پرداخت</span><span>{{ fa_price($subtotal + $deliveryEstimate) }}</span></div>
                    </dl>
                    <button type="submit" class="btn btn-primary btn-lg btn-block mt-5">ثبت سفارش</button>
                    <p class="hint mt-3">با ثبت سفارش، <a href="{{ route('pages.show', 'terms') }}" class="link">قوانین نوش‌جان</a> را می‌پذیرید.</p>
                </div>
            </aside>
        </form>
    </div>
@endsection

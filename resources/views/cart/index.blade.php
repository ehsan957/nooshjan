@extends('layouts.app')
@section('title', 'سبد خرید – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="سبد خرید" subtitle="موارد را بررسی کنید و به مرحلهٔ تحویل و پرداخت بروید." />

        @if ($items->isEmpty())
            <x-ui.empty icon="shopping-cart" title="سبد خرید شما خالی است" text="از میان غذاهای امروز چیزی انتخاب کنید؛ چند پرس تازه منتظر شماست.">
                <a href="{{ route('explore') }}" class="btn btn-primary btn-lg">دیدن غذاهای امروز</a>
            </x-ui.empty>
        @else
            <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
                <div class="space-y-5">
                    @foreach ($byCook as $cookId => $lines)
                        @php($cook = $lines->first()->menuItem->cook)
                        <section class="card overflow-hidden">
                            <header class="flex items-center justify-between border-b border-sand-100 bg-sand-50/60 px-4 py-3">
                                <a href="{{ route('cooks.show', $cook) }}" class="flex items-center gap-2 text-sm font-bold hover:text-brand-700">
                                    <img src="{{ $cook->logoUrl() }}" alt="" class="h-8 w-8 rounded-full object-cover" />
                                    {{ $cook->kitchen_name }}
                                </a>
                                <span class="text-xs text-ink-500">{{ $lines->first()->menuItem->windowLabel() }} · {{ jalali_day_label($lines->first()->menuItem->serve_date) }}</span>
                            </header>
                            @foreach ($lines as $line)
                                <div class="flex items-center gap-4 px-4 py-4">
                                    <img src="{{ $line->menuItem->imageUrl() }}" alt="" class="h-16 w-16 shrink-0 rounded-xl object-cover" />
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('dishes.show', $line->menuItem->dish) }}" class="font-bold hover:text-brand-700">{{ $line->menuItem->dish->name }}</a>
                                        @if ($line->note)<p class="text-xs text-ink-500">یادداشت: {{ $line->note }}</p>@endif
                                        <p class="mt-1 text-sm font-extrabold">{{ fa_price($line->menuItem->effectivePrice()) }}</p>
                                    </div>
                                    <form method="post" action="{{ route('cart.update') }}" class="flex items-center rounded-xl bg-sand-100" x-data>
                                        @csrf
                                        <input type="hidden" name="cart_item_id" value="{{ $line->id }}" />
                                        <button type="button" class="stepper-btn bg-transparent" onclick="this.nextElementSibling.stepDown(); this.closest('form').requestSubmit()"><x-icon name="minus" class="h-4 w-4" /></button>
                                        <input type="number" name="qty" value="{{ $line->qty }}" min="1" max="20" class="w-10 border-0 bg-transparent p-0 text-center text-sm font-bold focus:ring-0 no-spin" onchange="this.form.requestSubmit()" />
                                        <button type="button" class="stepper-btn bg-transparent" onclick="this.previousElementSibling.stepUp(); this.closest('form').requestSubmit()"><x-icon name="plus" class="h-4 w-4" /></button>
                                    </form>
                                    <div class="w-24 text-end text-sm font-bold">{{ fa_price($line->lineTotal()) }}</div>
                                    <form method="post" action="{{ route('cart.remove') }}">
                                        @csrf
                                        <input type="hidden" name="cart_item_id" value="{{ $line->id }}" />
                                        <button type="submit" class="icon-btn h-9 w-9 text-ink-400 hover:text-rose-600" aria-label="حذف"><x-icon name="trash" class="h-5 w-5" /></button>
                                    </form>
                                </div>
                            @endforeach
                        </section>
                    @endforeach
                </div>

                <aside class="h-fit lg:sticky lg:top-20">
                    <div class="card p-5">
                        <h3 class="font-bold">خلاصهٔ سفارش</h3>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-ink-600">جمع اقلام</dt><dd class="font-semibold">{{ fa_price($subtotal) }}</dd></div>
                            <div class="flex justify-between text-ink-500"><dt>هزینهٔ ارسال</dt><dd>در مرحلهٔ بعد</dd></div>
                        </dl>
                        <div class="mt-4 border-t border-sand-200 pt-4 text-sm">
                            <div class="flex justify-between font-extrabold"><span>جمع کل</span><span class="text-base">{{ fa_price($subtotal) }}</span></div>
                            <p class="hint">هزینهٔ پیک (در صورت انتخاب) و تخفیف‌ها در مرحلهٔ بعد محاسبه می‌شود.</p>
                        </div>
                        @auth
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg btn-block mt-4">ادامهٔ فرایند سفارش</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block mt-4">ورود و ادامهٔ سفارش</a>
                            <p class="hint mt-2 text-center">برای ثبت سفارش وارد حساب شوید؛ اقلام سبد حفظ می‌شود.</p>
                        @endauth
                        <a href="{{ route('explore') }}" class="btn btn-ghost btn-block mt-2">افزودن غذای بیشتر</a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection

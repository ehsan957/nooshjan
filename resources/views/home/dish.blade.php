@extends('layouts.app')
@section('title', $dish->name.' – '.$dish->cook->kitchen_name)

@section('content')
    @include('partials.flash')
    @php($images = $dish->imageUrls())
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
        <nav class="mb-4 flex items-center gap-1.5 text-xs text-ink-500">
            <a href="{{ route('home') }}" class="hover:text-brand-700">خانه</a>
            <x-icon name="chevron-left" class="h-3.5 w-3.5" />
            @if ($dish->category)
                <a href="{{ route('explore', ['category' => $dish->category_id]) }}" class="hover:text-brand-700">{{ $dish->category->name }}</a>
                <x-icon name="chevron-left" class="h-3.5 w-3.5" />
            @endif
            <span class="text-ink-800">{{ $dish->name }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1.1fr_1fr]">
            {{-- Gallery --}}
            <div x-data="gallery({{ count($images) }})">
                <div class="relative aspect-[4/3] overflow-hidden rounded-3xl bg-sand-100">
                    @foreach ($images as $i => $url)
                        <img src="{{ $url }}" alt="{{ $dish->name }}" class="absolute inset-0 h-full w-full object-cover transition-opacity duration-300 {{ $i ? 'opacity-0' : 'opacity-100' }}" :class="active === {{ $i }} ? 'opacity-100' : 'opacity-0'" />
                    @endforeach
                    @if (count($images) > 1)
                        <button type="button" class="absolute start-3 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/90 text-ink-800 shadow hover:bg-white" @click="prev()" aria-label="قبلی"><x-icon name="chevron-right" class="h-5 w-5" /></button>
                        <button type="button" class="absolute end-3 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-white/90 text-ink-800 shadow hover:bg-white" @click="next()" aria-label="بعدی"><x-icon name="chevron-left" class="h-5 w-5" /></button>
                    @endif
                </div>
                @if (count($images) > 1)
                    <div class="mt-3 flex gap-2">
                        @foreach ($images as $i => $url)
                            <button type="button" class="h-16 w-20 cursor-pointer overflow-hidden rounded-xl ring-2 transition {{ $i ? 'ring-transparent' : 'ring-brand-500' }}" :class="active === {{ $i }} ? 'ring-2 ring-brand-500' : 'ring-transparent hover:ring-sand-300'" @click="active = {{ $i }}">
                                <img src="{{ $url }}" alt="" class="h-full w-full object-cover" />
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Info + order --}}
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h1 class="text-2xl font-extrabold sm:text-3xl">{{ $dish->name }}</h1>
                        <a href="{{ route('cooks.show', $dish->cook) }}" class="mt-2 flex items-center gap-2 text-sm text-ink-600 hover:text-brand-700">
                            <img src="{{ $dish->cook->logoUrl() }}" alt="" class="h-7 w-7 rounded-full object-cover" />
                            <span class="font-semibold">{{ $dish->cook->kitchen_name }}</span>
                            <x-ui.rating :value="$dish->cook->rating_avg" :count="$dish->cook->rating_count" />
                        </a>
                    </div>
                    <form method="post" action="{{ route('favorites.toggle') }}">
                        @csrf
                        <input type="hidden" name="type" value="dish" />
                        <input type="hidden" name="id" value="{{ $dish->id }}" />
                        <button type="submit" class="btn {{ $favorited ? 'btn-danger' : 'btn-secondary' }} btn-sm"><x-icon name="{{ $favorited ? 'heart-solid' : 'heart' }}" class="h-4 w-4" /> {{ $favorited ? 'در علاقه‌مندی‌ها' : 'علاقه‌مندی' }}</button>
                    </form>
                </div>

                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach ($dish->dietaryLabels() as $tag)
                        <span class="badge bg-herb-50 text-herb-700 ring-herb-200"><x-icon name="leaf" class="h-3.5 w-3.5" /> {{ $tag }}</span>
                    @endforeach
                    @for ($i = 1; $i <= $dish->spice_level; $i++)<span class="badge bg-rose-50 text-rose-700 ring-rose-200">تند</span>@endfor
                    @if ($dish->calories)<span class="badge bg-sand-100 text-ink-600 ring-sand-200">{{ fa_num($dish->calories) }} کالری</span>@endif
                    @if ($dish->prep_minutes)<span class="badge bg-sand-100 text-ink-600 ring-sand-200"><x-icon name="clock" class="h-3.5 w-3.5" /> {{ fa_duration($dish->prep_minutes) }}</span>@endif
                </div>

                <p class="mt-5 text-[15px] leading-8 text-ink-700">{{ $dish->description }}</p>

                @if ($dish->ingredients)
                    <div class="mt-5">
                        <h3 class="text-sm font-bold text-ink-800">مواد اولیه</h3>
                        <p class="mt-1 text-sm leading-6 text-ink-600">{{ $dish->ingredients }}</p>
                    </div>
                @endif

                @if ($dish->allergenLabels())
                    <div class="mt-4 flex items-center gap-2 rounded-xl bg-amber-50 px-3 py-2 text-xs text-amber-800 ring-1 ring-amber-200">
                        <x-icon name="exclamation-triangle" class="h-4 w-4" />
                        حاوی: {{ implode('، ', $dish->allergenLabels()) }}
                    </div>
                @endif

                {{-- Orderable portions --}}
                <div class="card mt-6 p-4">
                    <h3 class="font-bold">سفارش این غذا</h3>
                    @if ($dish->menuItems->isEmpty())
                        <p class="mt-2 text-sm text-ink-500">امروز پرس‌هایی برای این غذا ثبت نشده است. آشپزخانه را دنبال کنید تا با گذاشتن غذا خبردار شوید.</p>
                    @endif
                    @foreach ($dish->menuItems as $item)
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-sand-50 p-3.5">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 text-sm">
                                    <span class="font-bold">{{ $item->serve_date->isToday() ? 'امروز' : fa_date($item->serve_date, true) }}</span>
                                    <span class="badge bg-white text-ink-700 ring-sand-200"><x-icon name="clock" class="h-3.5 w-3.5" /> آماده از {{ $item->windowLabel() }}</span>
                                    @if ($item->note)<span class="w-full text-xs text-ink-500">«{{ $item->note }}»</span>@endif
                                </div>
                                <div class="mt-1 flex items-center gap-3 text-xs">
                                    <span class="font-extrabold text-ink-900">{{ fa_price($item->effectivePrice()) }}</span>
                                    <span class="{{ $item->remaining() ? 'text-herb-600' : 'text-rose-600' }}">{{ $item->isSoldOut() ? 'تمام شد' : fa_num($item->remaining()).' پرس باقی‌مانده' }}</span>
                                </div>
                            </div>
                            <form method="post" action="{{ route('cart.add') }}" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="menu_item_id" value="{{ $item->id }}" />
                                <div class="flex items-center rounded-xl bg-white ring-1 ring-sand-300" x-data="{ qty: 1 }">
                                    <button type="button" class="stepper-btn h-9 w-9 border-e border-sand-200 rounded-e-none" @click="qty = Math.max(1, qty - 1)"><x-icon name="minus" class="h-4 w-4" /></button>
                                    <input type="number" name="qty" x-model="qty" value="1" min="1" max="{{ $item->remaining() ?: 1 }}" class="w-12 border-0 bg-transparent p-0 text-center text-sm font-bold focus:ring-0 no-spin" />
                                    <button type="button" class="stepper-btn h-9 w-9 border-s border-sand-200 rounded-s-none" @click="qty = Math.min({{ $item->remaining() ?: 1 }}, qty + 1)"><x-icon name="plus" class="h-4 w-4" /></button>
                                </div>
                                <button type="submit" class="btn btn-primary" @disabled($item->isSoldOut() || $item->orderDeadlinePassed())>
                                    <x-icon name="shopping-cart" class="h-5 w-5" /> افزودن به سبد
                                </button>
                            </form>
                        </div>
                    @endforeach
                    @if ($dish->menuItems->isNotEmpty())
                        <p class="hint mt-3">سفارش برای {{ $dish->menuItems->first()->serve_date->isToday() ? 'امروز' : fa_date($dish->menuItems->first()->serve_date, true) }} تا ساعت {{ fa_time($dish->menuItems->first()->ready_until) }} پذیرفته می‌شود؛ مبلغ در مرحلهٔ بعد انتخاب می‌شود (نقدی، کیف پول یا آنلاین).</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Cook card + reviews --}}
        <div class="mt-12 grid gap-8 lg:grid-cols-3">
            <div class="card p-5 lg:col-span-1">
                <h3 class="font-bold">دربارهٔ آشپزخانه</h3>
                <div class="mt-3 flex items-center gap-3">
                    <img src="{{ $dish->cook->logoUrl() }}" alt="" class="h-14 w-14 rounded-2xl object-cover" />
                    <div>
                        <a href="{{ route('cooks.show', $dish->cook) }}" class="font-bold hover:text-brand-700">{{ $dish->cook->kitchen_name }}</a>
                        <p class="text-xs text-ink-500">{{ $dish->cook->city?->name }} · {{ fa_num($dish->cook->orders_count) }} سفارش موفق</p>
                    </div>
                </div>
                <p class="mt-3 line-clamp-3 text-sm leading-6 text-ink-600">{{ $dish->cook->bio }}</p>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach ($dish->cook->allowedDeliveryModes() as $mode)
                        <span class="badge bg-sand-100 text-ink-700 ring-sand-200">{{ delivery_mode_label($mode) }}</span>
                    @endforeach
                    @foreach ($dish->cook->allowedPaymentMethods() as $method)
                        <span class="badge bg-sand-100 text-ink-700 ring-sand-200">{{ payment_method_label($method) }}</span>
                    @endforeach
                </div>
                <div class="mt-4 flex gap-2">
                    <form method="post" action="{{ route('cooks.follow', $dish->cook) }}">
                        @csrf
                        <button type="submit" class="btn {{ $followed ? 'btn-secondary' : 'btn-dark' }} btn-sm btn-block"><x-icon name="{{ $followed ? 'check' : 'plus' }}" class="h-4 w-4" /> {{ $followed ? 'در حال دنبال کردن' : 'دنبال کردن آشپزخانه' }}</button>
                    </form>
                    <a href="{{ route('cooks.show', $dish->cook) }}" class="btn btn-ghost btn-sm">مشاهدهٔ آشپزخانه</a>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold">نظر مشتریان دربارهٔ {{ $dish->cook->kitchen_name }}</h3>
                    <form method="post" action="{{ route('reports.store') }}" x-data="{ open: false }">
                        @csrf
                        <input type="hidden" name="subject_type" value="dish" />
                        <input type="hidden" name="subject_id" value="{{ $dish->id }}" />
                        <input type="hidden" name="reason" value="inappropriate" />
                        <button type="button" class="text-xs text-ink-400 hover:text-rose-600" @click="if (confirm('گزارش این غذا به دلیل محتوای نامناسب ثبت شود؟')) { $el.form.submit(); }">گزارش غذا</button>
                    </form>
                </div>
                <div class="mt-4 space-y-4">
                    @forelse ($reviews as $review)
                        <div class="card p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="avatar h-8 w-8 text-xs">{{ mb_substr($review->displayName(), 0, 1) }}</span>
                                    <span class="text-sm font-semibold">{{ $review->displayName() }}</span>
                                </div>
                                <span class="flex items-center gap-1 text-xs text-ink-500"><x-icon name="star-solid" class="h-4 w-4 text-gold-500" /> {{ fa_digits($review->rating) }} · {{ fa_relative($review->created_at) }}</span>
                            </div>
                            @if ($review->comment)
                                <p class="mt-2 text-sm leading-6 text-ink-700">{{ $review->comment }}</p>
                            @endif
                            @if ($review->reply)
                                <div class="mt-3 rounded-xl bg-brand-50 p-3 text-sm leading-6 text-ink-700">
                                    <span class="font-bold text-brand-800">پاسخ آشپزخانه:</span> {{ $review->reply }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <x-ui.empty icon="chat-bubble-left-right" title="هنوز نظری ثبت نشده" text="اولین نفری باشید که تجربهٔ خود را با دیگران به اشتراک می‌گذارد." />
                    @endforelse
                </div>
                @if ($reviews->count() >= 6)
                    <a href="{{ route('cooks.show', $dish->cook) }}" class="link mt-4 inline-block text-sm">همهٔ نظرات</a>
                @endif
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-12">
                <h2 class="mb-4 text-xl font-extrabold">غذاهای مشابه امروز</h2>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-ui.dish-card :item="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

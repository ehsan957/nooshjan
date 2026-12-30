@extends('layouts.app')
@section('title', $cook->kitchen_name.' – نوش‌جان')

@section('content')
    @include('partials.flash')
    <div class="relative h-56 overflow-hidden bg-ink-900 sm:h-72">
        <img src="{{ $cook->coverUrl() }}" alt="" class="h-full w-full object-cover opacity-80" />
        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/90 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0">
            <div class="mx-auto flex max-w-7xl items-end gap-4 px-4 pb-5 sm:px-6">
                <img src="{{ $cook->logoUrl() }}" alt="{{ $cook->kitchen_name }}" class="h-20 w-20 rounded-3xl border-4 border-white object-cover shadow-lift sm:h-24 sm:w-24" />
                <div class="min-w-0 flex-1 text-white">
                    <h1 class="truncate text-2xl font-extrabold">{{ $cook->kitchen_name }}</h1>
                    <div class="mt-1 flex flex-wrap items-center gap-3 text-sm text-white/85">
                        <span class="inline-flex items-center gap-1"><x-icon name="map-pin" class="h-4 w-4" /> {{ $cook->city?->name }}</span>
                        <span class="inline-flex items-center gap-1 text-gold-300"><x-icon name="star-solid" class="h-4 w-4" /> {{ $cook->rating_count ? fa_digits(number_format($cook->rating_avg, 1)).' ('.fa_num($cook->rating_count).' نظر)' : 'جدید' }}</span>
                        <span class="inline-flex items-center gap-1"><x-icon name="receipt-percent" class="h-4 w-4" /> {{ fa_num($cook->orders_count) }} سفارش</span>
                        <span class="inline-flex items-center gap-1"><x-icon name="users" class="h-4 w-4" /> {{ fa_num($cook->followers_count) }} دنبال‌کننده</span>
                        <span class="badge {{ $cook->is_open ? 'bg-herb-500/30 text-white ring-herb-300/40' : 'bg-white/20 text-white ring-white/30' }}">{{ $cook->is_open ? 'سفارش‌گیری فعال' : 'موقتاً بسته' }}</span>
                    </div>
                </div>
                @auth
                    <form method="post" action="{{ route('cooks.follow', $cook) }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="btn {{ $followed ? 'btn-secondary' : 'btn-primary' }}"><x-icon name="{{ $followed ? 'check' : 'plus' }}" class="h-5 w-5" /> {{ $followed ? 'دنبال می‌کنید' : 'دنبال کردن' }}</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        @auth
            <form method="post" action="{{ route('cooks.follow', $cook) }}" class="mb-4 sm:hidden">
                @csrf
                <button type="submit" class="btn {{ $followed ? 'btn-secondary' : 'btn-primary' }} btn-block">{{ $followed ? 'در حال دنبال کردن' : 'دنبال کردن آشپزخانه' }}</button>
            </form>
        @endauth

        <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
            <div>
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-extrabold">منوی این آشپزخانه</h2>
                    <span class="text-xs text-ink-500">پرس‌های باقی‌مانده به‌صورت زنده به‌روزرسانی می‌شود</span>
                </div>
                @if ($menu->isNotEmpty())
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        @foreach ($menu as $item)
                            <x-ui.dish-card :item="$item" :favorited="$item->dish->isFavoritedBy(auth()->user())" />
                        @endforeach
                    </div>
                @else
                    <x-ui.empty icon="fire" title="فعلاً پرس‌هایی ثبت نشده" text="آشپزخانه را دنبال کنید تا به‌محض گذاشتن غذای جدید خبردار شوید." class="mt-4" />
                @endif

                @if ($dishes->isNotEmpty())
                    <h2 class="mt-10 text-xl font-extrabold">غذاهای این آشپزخانه</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($dishes as $dish)
                            <a href="{{ route('dishes.show', $dish) }}" class="card flex gap-3 p-3 transition hover:shadow-lift">
                                <img src="{{ $dish->coverUrl() }}" alt="" class="h-20 w-20 shrink-0 rounded-xl object-cover" />
                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-bold">{{ $dish->name }}</h3>
                                    <p class="line-clamp-2 text-xs leading-5 text-ink-500">{{ $dish->description }}</p>
                                    <div class="mt-1 flex items-center justify-between text-xs">
                                        <span class="font-bold">{{ fa_price($dish->price) }}</span>
                                        @if ($dish->isFavoritedBy(auth()->user()))<x-icon name="heart-solid" class="h-4 w-4 text-rose-500" />@endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <h2 class="mt-10 text-xl font-extrabold">نظر مشتریان</h2>
                <div class="mt-4 space-y-4">
                    @forelse ($reviews as $review)
                        <div class="card p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="avatar h-8 w-8 text-xs">{{ mb_substr($review->displayName(), 0, 1) }}</span>
                                    <div>
                                        <span class="text-sm font-semibold">{{ $review->displayName() }}</span>
                                        @if ($review->order)
                                            <span class="block text-[11px] text-ink-400">خریدار: {{ $review->order->items->first()?->name }}</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="flex items-center gap-1 text-xs text-ink-500"><x-icon name="star-solid" class="h-4 w-4 text-gold-500" /> {{ fa_digits($review->rating) }} · {{ fa_relative($review->created_at) }}</span>
                            </div>
                            @if ($review->comment)<p class="mt-2 text-sm leading-6 text-ink-700">{{ $review->comment }}</p>@endif
                            @if ($review->reply)
                                <div class="mt-3 rounded-xl bg-brand-50 p-3 text-sm leading-6 text-ink-700"><span class="font-bold text-brand-800">پاسخ آشپزخانه:</span> {{ $review->reply }}</div>
                            @endif
                        </div>
                    @empty
                        <x-ui.empty icon="chat-bubble-left-right" title="هنوز نظری ثبت نشده" />
                    @endforelse
                </div>
                <div class="mt-6">{{ $reviews->links() }}</div>
            </div>

            <aside class="space-y-5">
                <div class="card p-5">
                    <h3 class="font-bold">دربارهٔ آشپزخانه</h3>
                    <p class="mt-2 text-sm leading-7 text-ink-600">{{ $cook->bio }}</p>
                    @if ($cook->specialtiesList())
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($cook->specialtiesList() as $s)
                                <span class="badge bg-brand-50 text-brand-700 ring-brand-100">{{ $s }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="card p-5">
                    <h3 class="font-bold">تحویل و پرداخت</h3>
                    <ul class="mt-3 space-y-2 text-sm text-ink-700">
                        <li class="flex items-center gap-2"><x-icon name="map-pin" class="h-5 w-5 text-brand-600" /> {{ $cook->city?->name }}{{ $cook->address ? '، '.$cook->address : '' }}</li>
                        @foreach ($cook->allowedDeliveryModes() as $mode)
                            <li class="flex items-center gap-2"><x-icon name="{{ config('nooshjan.delivery_modes.'.$mode.'.icon') }}" class="h-5 w-5 text-brand-600" /> {{ config("nooshjan.delivery_modes.$mode.label") }}@if ($mode === 'courier' && $cook->delivery_fee) — {{ fa_price($cook->delivery_fee) }}@endif</li>
                        @endforeach
                        @foreach ($cook->allowedPaymentMethods() as $method)
                            <li class="flex items-center gap-2"><x-icon name="{{ config('nooshjan.payment_methods.'.$method.'.icon') }}" class="h-5 w-5 text-brand-600" /> {{ config("nooshjan.payment_methods.$method.label") }}</li>
                        @endforeach
                        @if ($cook->min_order)
                            <li class="flex items-center gap-2"><x-icon name="information-circle" class="h-5 w-5 text-brand-600" /> حداقل سفارش {{ fa_price($cook->min_order) }}</li>
                        @endif
                        @if ($cook->free_delivery_min)
                            <li class="flex items-center gap-2"><x-icon name="truck" class="h-5 w-5 text-brand-600" /> ارسال رایگان برای سفارش بالای {{ fa_price($cook->free_delivery_min) }}</li>
                        @endif
                    </ul>
                </div>
                @auth
                    <form method="post" action="{{ route('reports.store') }}">
                        @csrf
                        <input type="hidden" name="subject_type" value="cook" />
                        <input type="hidden" name="subject_id" value="{{ $cook->id }}" />
                        <input type="hidden" name="reason" value="fraud" />
                        <button type="submit" class="btn btn-ghost btn-sm btn-block text-ink-400">گزارش آشپزخانه</button>
                    </form>
                @endauth
            </aside>
        </div>
    </div>
@endsection

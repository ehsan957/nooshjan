@props(['item' => null, 'dish' => null, 'favorited' => false])
@php
    $dish ??= $item?->dish;
    $cook = $dish?->cook ?? $item?->cook;
    $image = $item ? $item->imageUrl() : $dish->coverUrl();
    $price = $item ? $item->effectivePrice() : $dish->price;
    $href = route('dishes.show', $dish);
@endphp
<article class="card group overflow-hidden transition-shadow hover:shadow-lift">
    <a href="{{ $href }}" class="relative block aspect-[4/3] overflow-hidden bg-sand-100">
        <img src="{{ $image }}" alt="{{ $dish->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <div class="absolute inset-x-0 top-0 flex items-start justify-between p-2.5">
            @if ($item)
                <span class="badge bg-white/95 text-ink-800 ring-0 backdrop-blur">
                    <x-icon name="clock" class="h-3.5 w-3.5" /> {{ $item->windowLabel() }}
                </span>
            @endif
            <form method="post" action="{{ route('favorites.toggle') }}">
                @csrf
                <input type="hidden" name="type" value="dish" />
                <input type="hidden" name="id" value="{{ $dish->id }}" />
                <button type="submit" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/95 text-ink-600 backdrop-blur transition hover:text-rose-500" aria-label="علاقه‌مندی">
                    <x-icon name="{{ $favorited ? 'heart-solid' : 'heart' }}" class="h-4 w-4 {{ $favorited ? 'text-rose-500' : '' }}" />
                </button>
            </form>
        </div>
        @if ($item && $item->remaining() <= 3 && ! $item->isSoldOut())
            <span class="badge absolute bottom-2.5 start-2.5 bg-rose-600 text-white ring-0">فقط {{ fa_num($item->remaining()) }} پرس مانده</span>
        @endif
        @if ($item && $item->isSoldOut())
            <span class="absolute inset-0 flex items-center justify-center bg-ink-900/60 text-lg font-bold text-white">تمام شد</span>
        @endif
    </a>
    <div class="p-3.5">
        <div class="flex items-start justify-between gap-2">
            <h3 class="line-clamp-1 text-[15px] font-bold"><a href="{{ $href }}">{{ $dish->name }}</a></h3>
            <div class="shrink-0 text-end">
                <div class="text-sm font-extrabold text-ink-900">{{ fa_price($price) }}</div>
                <div class="text-[11px] text-ink-400">هر پرس</div>
            </div>
        </div>
        @if ($cook)
            <a href="{{ route('cooks.show', $cook) }}" class="mt-1.5 flex items-center gap-1.5 text-xs text-ink-500 hover:text-brand-700">
                <img src="{{ $cook->logoUrl() }}" alt="" class="h-5 w-5 rounded-full object-cover" />
                <span class="line-clamp-1">{{ $cook->kitchen_name }}</span>
                @if ($cook->rating_count > 0)
                    <span class="inline-flex items-center gap-0.5 text-gold-600"><x-icon name="star-solid" class="h-3 w-3" />{{ fa_digits(number_format($cook->rating_avg, 1)) }}</span>
                @endif
            </a>
        @endif
        <div class="mt-3 flex items-center justify-between">
            <div class="flex flex-wrap gap-1">
                @foreach (array_slice($dish->dietaryLabels(), 0, 2) as $tag)
                    <span class="badge bg-herb-50 text-herb-700 ring-herb-200">{{ $tag }}</span>
                @endforeach
                @if ($item && $item->serve_date->isToday())
                    <span class="badge bg-sand-100 text-ink-600 ring-sand-200">امروز</span>
                @elseif ($item)
                    <span class="badge bg-sand-100 text-ink-600 ring-sand-200">{{ fa_date($item->serve_date, true) }}</span>
                @endif
            </div>
            @if ($item)
                <form method="post" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="menu_item_id" value="{{ $item->id }}" />
                    <button type="submit" class="btn btn-primary btn-sm" @disabled($item->isSoldOut() || $item->orderDeadlinePassed())>
                        <x-icon name="plus" class="h-4 w-4" /> سفارش
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>

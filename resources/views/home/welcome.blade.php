@extends('layouts.app')
@section('title', 'نوش‌جان – غذای خانگی از آشپزخانهٔ همسایه')

@section('content')
    @include('partials.flash')

    {{-- Hero --}}
    @if ($hero->isNotEmpty())
        <section class="relative overflow-hidden" x-data="{ i: 0 }" x-init="setInterval(() => i = (i + 1) % {{ $hero->count() }}, 6000)">
            @foreach ($hero as $b)
                <div class="relative h-[420px] sm:h-[480px] {{ $loop->index ? 'hidden' : '' }}" x-show="i === {{ $loop->index }}" x-transition:enter="transition duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                    <img src="{{ $b->imageUrl() }}" alt="{{ $b->title }}" class="absolute inset-0 h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-l from-ink-950/80 via-ink-950/40 to-transparent"></div>
                    <div class="relative mx-auto flex h-full max-w-7xl flex-col justify-end px-4 pb-24 text-white sm:px-6 sm:justify-center sm:pb-0">
                        <div class="max-w-xl">
                            <p class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold backdrop-blur"><x-icon name="sparkles" class="h-4 w-4" /> غذای خانگی، همان‌طور که دوست دارید</p>
                            <h1 class="hero-title text-3xl font-black leading-tight sm:text-5xl">{{ $b->title }}</h1>
                            @if ($b->subtitle)
                                <p class="hero-title mt-4 text-base text-white/90 sm:text-lg">{{ $b->subtitle }}</p>
                            @endif
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="{{ $b->link ?: route('explore') }}" class="btn btn-primary btn-lg">سفارش غذا <x-icon name="arrow-long-left" class="h-5 w-5" /></a>
                                <a href="{{ route('become-cook') }}" class="btn btn-lg border border-white/40 bg-white/10 text-white backdrop-blur hover:bg-white/20">آشپزخانهٔ شما در نوش‌جان</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="absolute bottom-5 start-1/2 flex -translate-x-1/2 gap-1.5 sm:start-auto sm:translate-x-0 sm:me-6 sm:bottom-6">
                @foreach ($hero as $b)
                    <button type="button" class="h-1.5 rounded-full bg-white/50 transition-all" :class="i === {{ $loop->index }} ? 'w-6 bg-white' : 'w-2'" @click="i = {{ $loop->index }}" aria-label="اسلاید {{ $loop->index + 1 }}"></button>
                @endforeach
            </div>
        </section>
    @else
        <section class="relative overflow-hidden bg-gradient-to-l from-brand-700 via-brand-600 to-brand-500 text-white">
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-24">
                <div>
                    <h1 class="text-3xl font-black leading-tight sm:text-5xl">غذای خانگی، از آشپزخانهٔ همسایه</h1>
                    <p class="mt-4 text-lg text-white/90">از قورمه‌سبزی خانم مریم تا آش رشتهٔ مادربزرگ؛ سفارش دهید، حضوری تحویل بگیرید یا با پیک بفرستید.</p>
                    <form action="{{ route('explore') }}" method="get" class="mt-6 flex gap-2 rounded-2xl bg-white p-2 shadow-lift">
                        <input type="search" name="q" placeholder="چه غذایی می‌خواهید؟" class="input border-0 ring-0 focus:ring-0" />
                        <button class="btn btn-primary">جستجو</button>
                    </form>
                </div>
                <div class="hidden md:block">
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($todaysMenu->take(4) as $item)
                            <a href="{{ route('dishes.show', $item->dish) }}" class="group relative overflow-hidden rounded-3xl shadow-lift">
                                <img src="{{ $item->imageUrl() }}" alt="{{ $item->dish->name }}" class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105" />
                                <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-950/80 to-transparent px-3 pb-2 pt-8 text-sm font-bold">{{ $item->dish->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="mx-auto max-w-7xl px-4 sm:px-6">
        {{-- Categories --}}
        <section class="-mt-6 relative z-10">
            <div class="card flex gap-2 overflow-x-auto p-3 hide-scrollbar">
                @foreach ($categories as $category)
                    <a href="{{ route('explore', ['category' => $category->id]) }}" class="flex shrink-0 items-center gap-2 rounded-xl bg-sand-50 px-4 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-brand-50 hover:text-brand-800">
                        <x-icon name="{{ $category->icon ?: 'sparkles' }}" class="h-5 w-5 text-brand-600" />
                        {{ $category->name }}
                        <span class="text-xs text-ink-400">{{ fa_num($category->dishes_count) }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Today's food --}}
        <section class="mt-12">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold">غذاهای امروز</h2>
                    <p class="mt-1 text-sm text-ink-500">تازه، خانگی و محدود — هر پرس که تمام شود تمام است.</p>
                </div>
                <a href="{{ route('explore') }}" class="link text-sm">همهٔ غذاها <x-icon name="arrow-long-left" class="inline h-4 w-4" /></a>
            </div>
            @if ($todaysMenu->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($todaysMenu as $item)
                        <x-ui.dish-card :item="$item" />
                    @endforeach
                </div>
            @else
                <x-ui.empty icon="fire" title="هنوز غذایی برای امروز ثبت نشده" text="آشپزها معمولاً از صبح منوی امروز را می‌گذارند؛ کمی بعد دوباره سر بزنید.">
                    <a href="{{ route('explore', ['when' => 'any']) }}" class="btn btn-primary">دیدن منوهای روزهای آینده</a>
                </x-ui.empty>
            @endif
        </section>

        {{-- Promo banners --}}
        @if ($promos->isNotEmpty())
            <section class="mt-12 grid gap-5 sm:grid-cols-2">
                @foreach ($promos as $b)
                    <a href="{{ $b->link ?: route('explore') }}" class="group relative overflow-hidden rounded-3xl bg-ink-900 shadow-soft">
                        <img src="{{ $b->imageUrl() }}" alt="{{ $b->title }}" class="h-52 w-full object-cover opacity-80 transition duration-500 group-hover:scale-105" />
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/90 to-ink-950/10"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                            <h3 class="text-lg font-bold">{{ $b->title }}</h3>
                            <p class="text-sm text-white/80">{{ $b->subtitle }}</p>
                        </div>
                    </a>
                @endforeach
            </section>
        @endif

        {{-- Top cooks --}}
        <section class="mt-12">
            <div class="mb-5 flex items-end justify-between gap-4">
                <h2 class="text-2xl font-extrabold">آشپزخانه‌های محله</h2>
                <a href="{{ route('explore', ['sort' => 'rating']) }}" class="link text-sm">همهٔ آشپزخانه‌ها</a>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cooks as $cook)
                    <a href="{{ route('cooks.show', $cook) }}" class="card flex gap-4 p-4 transition hover:shadow-lift">
                        <img src="{{ $cook->logoUrl() }}" alt="{{ $cook->kitchen_name }}" class="h-20 w-20 shrink-0 rounded-2xl object-cover" />
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="truncate text-base font-bold">{{ $cook->kitchen_name }}</h3>
                                @if ($cook->is_open)
                                    <span class="badge bg-herb-50 text-herb-700 ring-herb-200"><span class="h-1.5 w-1.5 rounded-full bg-herb-500"></span> فعال</span>
                                @else
                                    <span class="badge bg-sand-100 text-ink-500 ring-sand-200">موقتاً بسته</span>
                                @endif
                            </div>
                            <div class="mt-1 flex items-center gap-2 text-xs text-ink-500">
                                <x-ui.rating :value="$cook->rating_avg" :count="$cook->rating_count" />
                                <span>·</span>
                                <span class="inline-flex items-center gap-0.5"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $cook->city?->name }}</span>
                            </div>
                            @if ($cook->specialtiesList())
                                <p class="mt-2 line-clamp-2 text-xs leading-5 text-ink-500">{{ implode(' · ', $cook->specialtiesList()) }}</p>
                            @endif
                            <div class="mt-2 flex gap-1.5">
                                @foreach ($cook->allowedDeliveryModes() as $mode)
                                    <span class="badge bg-sand-50 text-ink-600 ring-sand-200"><x-icon name="{{ config('nooshjan.delivery_modes.'.$mode.'.icon') }}" class="h-3.5 w-3.5" /> {{ delivery_mode_label($mode) }}</span>
                                @endforeach
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- How it works --}}
        <section class="mt-12">
            <div class="card grid gap-8 bg-ink-900 p-8 text-white sm:p-10 md:grid-cols-3">
                @foreach ([['magnifying-glass', '۱. انتخاب کنید', 'غذای امروز را از آشپزخانه‌های اطراف انتخاب کنید و پرس‌های باقی‌مانده را ببینید.'], ['credit-card', '۲. سفارش و پرداخت', 'حضوری یا با پیک؛ نقدی، از کیف پول یا پرداخت آنلاین.'], ['fire', '۳. گرم و تازه تحویل بگیرید', 'آشپز در بازهٔ اعلام‌شده آماده می‌کند و وضعیت سفارش را لحظه‌به‌لحظه می‌بینید.']] as [$icon, $title, $text])
                    <div class="flex gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-brand-300"><x-icon name="{{ $icon }}" class="h-6 w-6" /></span>
                        <div>
                            <h3 class="font-bold">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-6 text-white/70">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Recipes --}}
        @if ($posts->isNotEmpty())
            <section class="mt-12">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <h2 class="text-2xl font-extrabold">دستور پخت‌های امروز</h2>
                    <a href="{{ route('posts.index') }}" class="link text-sm">همهٔ دستورها</a>
                </div>
                <div class="grid gap-5 sm:grid-cols-3">
                    @foreach ($posts as $post)
                        <a href="{{ $post->url() }}" class="card group overflow-hidden">
                            <div class="aspect-[16/9] overflow-hidden bg-sand-100">
                                <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                            </div>
                            <div class="p-4">
                                <span class="badge bg-brand-50 text-brand-700 ring-brand-100">{{ $post->typeLabel() }}</span>
                                <h3 class="mt-2 line-clamp-2 font-bold leading-6">{{ $post->title }}</h3>
                                <p class="mt-1 text-xs text-ink-500">{{ fa_relative($post->published_at) }} · {{ fa_num($post->readingMinutes()) }} دقیقه مطالعه</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Stats + become cook CTA --}}
        <section class="mt-12 grid gap-5 md:grid-cols-2">
            <div class="card grid grid-cols-3 divide-x divide-x-reverse divide-sand-200 p-6 text-center">
                @foreach ([['cooks', 'آشپزخانهٔ فعال', 'fire'], ['dishes', 'غذای خانگی', 'square-3-stack-3d'], ['orders', 'سفارش تحویل‌شده', 'receipt-percent']] as [$key, $label, $icon])
                    <div class="px-2">
                        <x-icon name="{{ $icon }}" class="mx-auto h-6 w-6 text-brand-600" />
                        <p class="mt-2 text-2xl font-extrabold">{{ fa_num($stats[$key]) }}</p>
                        <p class="text-xs text-ink-500">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
            @guest
                <div class="card flex flex-col justify-between bg-brand-600 p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">آشپزخانگی دارید؟</h3>
                        <p class="mt-1 text-sm leading-6 text-white/85">چند پرس اضافه پختید؟ آن را بگذارید، قیمت و زمان آماده‌بودن را تعیین کنید و همسایه‌ها سفارش می‌دهند.</p>
                    </div>
                    <a href="{{ route('become-cook') }}" class="btn btn-secondary btn-lg mt-4 self-start">ثبت درخواست آشپز</a>
                </div>
            @endguest
        </section>
    </div>
@endsection

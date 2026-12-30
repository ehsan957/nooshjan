@extends('layouts.app')
@section('title', 'غذاهای امروز – نوش‌جان')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="غذاهای امروز" subtitle="منتخب آشپزخانه‌های اطراف شما؛ با فیلترها دقیقاً همان چیزی را پیدا کنید که هوس کرده‌اید." />

        <form method="get" action="{{ route('explore') }}" x-data="{ more: false }" class="grid gap-6 lg:grid-cols-[280px_1fr]">
            <input type="hidden" name="sort" value="{{ $sort }}" />

            {{-- Filters --}}
            {{-- Mobile: filters stay collapsed behind a button --}}
            <aside class="card h-fit p-5 lg:sticky lg:top-20" :class="more ? '' : 'hidden lg:block'">
                <button type="button" class="btn btn-ghost btn-sm mb-3 lg:hidden" @click="more = false"><x-icon name="x-mark" class="h-4 w-4" /> بستن فیلترها</button>
                <h3 class="mb-4 flex items-center gap-2 font-bold"><x-icon name="funnel" class="h-5 w-5 text-brand-600" /> فیلترها</h3>

                <div class="space-y-5">
                    <div>
                        <span class="label">دسته‌بندی</span>
                        <div class="flex flex-wrap gap-1.5">
                            <label class="chip">
                                <input type="radio" name="category" value="" class="sr-only" @checked(! request('category')) /> همه
                            </label>
                            @foreach ($categories as $c)
                                <label class="chip">
                                    <input type="radio" name="category" value="{{ $c->id }}" class="sr-only" @checked(request('category') == $c->id) onchange="this.form.submit()" />
                                    {{ $c->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="label" for="city">شهر</label>
                        <select id="city" name="city" class="input" onchange="this.form.submit()">
                            <option value="">همهٔ شهرها</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected(request('city') == $city->id)>{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <span class="label">زمان آماده‌شدن</span>
                        <div class="flex gap-1.5">
                            @foreach ([['today', 'امروز'], ['tomorrow', 'فردا'], ['any', 'روزهای دیگر']] as [$value, $label])
                                <label class="chip flex-1 justify-center">
                                    <input type="radio" name="when" value="{{ $value }}" class="sr-only" @checked($when === $value) onchange="this.form.submit()" />
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <span class="label">روش تحویل</span>
                        <div class="flex gap-1.5">
                            @foreach (['pickup', 'courier'] as $mode)
                                <label class="chip flex-1 justify-center">
                                    <input type="radio" name="mode" value="{{ $mode }}" class="sr-only" @checked(request('mode') === $mode) onchange="this.form.submit()" />
                                    {{ delivery_mode_label($mode) }}
                                </label>
                            @endforeach
                            @if (request('mode'))
                                <label class="chip"><input type="radio" name="mode" value="" class="sr-only" checked onchange="this.form.submit()" /> همه</label>
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="label">ویژگی غذا</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach (['vegetarian' => 'گیاهی', 'gluten_free' => 'بدون گلوتن', 'low_calorie' => 'کم‌کالری', 'traditional' => 'سنتی'] as $value => $label)
                                <label class="chip">
                                    <input type="radio" name="diet" value="{{ $value }}" class="sr-only" @checked(request('diet') === $value) onchange="this.form.submit()" />
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <span class="label">بازهٔ قیمت (تومان)</span>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min" value="{{ request('min') }}" min="0" placeholder="از" class="input no-spin" />
                            <span class="text-ink-400">تا</span>
                            <input type="number" name="max" value="{{ request('max') }}" min="0" placeholder="تا" class="input no-spin" />
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">اعمال فیلترها</button>
                        <a href="{{ route('explore') }}" class="btn btn-secondary">پاک کردن</a>
                    </div>
                </div>
            </aside>

            {{-- Results --}}
            <div class="min-w-0">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3 lg:hidden">
                    <button type="button" class="btn btn-secondary btn-sm" @click="more = true"><x-icon name="funnel" class="h-4 w-4" /> فیلترها</button>
                    <a href="{{ route('explore') }}" class="text-xs text-ink-500">حذف فیلترها</a>
                </div>
                <div class="mb-4 hidden flex-wrap items-center justify-between gap-3 lg:flex">
                    <p class="text-sm text-ink-600">
                        @if ($q)
                            نتایج برای «<span class="font-bold text-ink-900">{{ $q }}</span>» —
                        @endif
                        {{ fa_num($items->total()) }} غذا
                    </p>
                    <div class="flex items-center gap-2">
                        <label for="sort" class="text-sm text-ink-500">مرتب‌سازی:</label>
                        <select id="sort" name="sort" class="input w-auto py-2" onchange="this.form.submit()">
                            <option value="recommended" @selected($sort === 'recommended')?>زودترین آماده‌شدن</option>
                            <option value="newest" @selected($sort === 'newest')?>جدیدترین</option>
                            <option value="price_asc" @selected($sort === 'price_asc')?>ارزان‌ترین</option>
                            <option value="price_desc" @selected($sort === 'price_desc')?>گران‌ترین</option>
                            <option value="rating" @selected($sort === 'rating')?>محبوب‌ترین آشپزخانه</option>
                        </select>
                    </div>
                </div>

                @if ($q)
                    <div class="mb-4">
                        <input type="search" name="q" value="{{ $q }}" placeholder="جستجوی غذا، آشپزخانه یا دسته…" class="input" />
                    </div>
                @endif

                @if ($items->isNotEmpty())
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($items as $item)
                            <x-ui.dish-card :item="$item" :favorited="$item->dish->isFavoritedBy(auth()->user())" />
                        @endforeach
                    </div>
                    <div class="mt-8">{{ $items->links() }}</div>
                @else
                    <x-ui.empty icon="magnifying-glass" title="غذایی با این مشخصات پیدا نشد" text="فیلترها را تغییر دهید یا غذاهای فردا را ببینید.">
                        <a href="{{ route('explore', ['when' => 'tomorrow']) }}" class="btn btn-primary">منوی فردا</a>
                    </x-ui.empty>
                @endif
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'علاقه‌مندی‌ها – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="علاقه‌مندی‌ها" subtitle="غذاها و آشپزخانه‌هایی که ذخیره کرده‌اید." />

        <h2 class="mb-4 text-lg font-bold">آشپزخانه‌های دنبال‌شده</h2>
        @if ($cooks->isNotEmpty())
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cooks as $cook)
                    <a href="{{ route('cooks.show', $cook) }}" class="card flex items-center gap-3 p-4 hover:shadow-lift">
                        <img src="{{ $cook->logoUrl() }}" alt="" class="h-14 w-14 rounded-2xl object-cover" />
                        <div class="min-w-0">
                            <p class="truncate font-bold">{{ $cook->kitchen_name }}</p>
                            <p class="text-xs text-ink-500">{{ $cook->city?->name }} · {{ fa_num($cook->liveMenuItems()->count()) }} غذای امروز</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-sm text-ink-500">هنوز آشپزخانه‌ای را دنبال نمی‌کنید.</p>
        @endif

        <h2 class="mb-4 mt-10 text-lg font-bold">غذاهای محبوب</h2>
        @if ($dishes->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($dishes as $dish)
                    @if ($item = $dish->menuItemFor())
                        <x-ui.dish-card :item="$item" :favorited="true" />
                    @else
                        <x-ui.dish-card :dish="$dish" :favorited="true" />
                    @endif
                @endforeach
            </div>
        @else
            <x-ui.empty icon="heart" title="غذایی ذخیره نشده" text="با لمس قلب روی هر غذا، آن را برای بعد ذخیره کنید."><a href="{{ route('explore') }}" class="btn btn-primary">غذاهای امروز</a></x-ui.empty>
        @endif
    </div>
@endsection

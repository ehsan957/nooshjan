@extends('layouts.app')
@section('title', $post->title)
@section('content')
    @include('partials.flash')
    <article class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <a href="{{ route('posts.index', ['type' => $post->type]) }}" class="text-sm text-ink-500 hover:text-brand-700">→ همهٔ {{ $post->typeLabel() }}ها</a>
        <div class="mt-4">
            <span class="badge bg-brand-50 text-brand-700 ring-brand-100">{{ $post->typeLabel() }}</span>
            @foreach ($post->tags ?? [] as $tag)
                <span class="badge bg-sand-100 text-ink-600 ring-sand-200">{{ $tag }}</span>
            @endforeach
        </div>
        <h1 class="mt-3 text-3xl font-black leading-tight sm:text-4xl">{{ $post->title }}</h1>
        <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-ink-500">
            <span class="inline-flex items-center gap-1.5"><span class="avatar h-7 w-7 text-xs">{{ $post->author?->initials() }}</span>{{ $post->author?->name }}</span>
            <span>{{ fa_date($post->published_at, true) }}</span>
            <span>{{ fa_num($post->readingMinutes()) }} دقیقه مطالعه</span>
            <span>{{ fa_num($post->views_count) }} بازدید</span>
        </div>

        @if ($post->cover)
            <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" class="mt-6 aspect-[16/9] w-full rounded-3xl object-cover shadow-soft" />
        @endif

        @if ($post->isRecipe() && ($post->ingredients || $post->prep_minutes || $post->servings))
            <div class="card mt-8 grid gap-6 p-6 sm:grid-cols-[1fr_200px]">
                <div>
                    <h2 class="text-lg font-bold">مواد لازم @if ($post->servings)(برای {{ fa_num($post->servings) }} نفر) @endif</h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-700">
                        @foreach ($post->ingredients ?? [] as $ing)
                            <li class="flex items-start gap-2"><x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-herb-600" /> {{ $ing }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="space-y-3 rounded-2xl bg-sand-50 p-4 text-sm">
                    @if ($post->prep_minutes)<div><p class="text-xs text-ink-500">آماده‌سازی</p><p class="font-bold">{{ fa_duration($post->prep_minutes) }}</p></div>@endif
                    @if ($post->cook_minutes)<div><p class="text-xs text-ink-500">پخت</p><p class="font-bold">{{ fa_duration($post->cook_minutes) }}</p></div>@endif
                    @if ($post->servings)<div><p class="text-xs text-ink-500">تعداد نفرات</p><p class="font-bold">{{ fa_num($post->servings) }} نفر</p></div>@endif
                </div>
            </div>
        @endif

        @if ($post->body)
            <div class="prose prose-rtl mt-8 max-w-none prose-headings:font-bold prose-img:rounded-2xl prose-a:text-brand-700">{!! $post->body !!}</div>
        @endif

        @if ($post->isRecipe() && $post->steps)
            <div class="mt-8">
                <h2 class="text-2xl font-extrabold">مراحل تهیه</h2>
                <ol class="mt-5 space-y-5">
                    @foreach ($post->steps as $i => $step)
                        <li class="flex gap-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ fa_num($i + 1) }}</span>
                            <p class="pt-1.5 text-[15px] leading-7 text-ink-700">{{ $step }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <div class="mt-12 border-t border-sand-200 pt-8">
                <h2 class="text-xl font-extrabold">{{ $post->isRecipe() ? 'دستورهای دیگر' : 'مقاله‌های دیگر' }}</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    @foreach ($related as $p)
                        <a href="{{ $p->url() }}" class="card p-4 transition hover:shadow-lift">
                            <h3 class="line-clamp-2 text-sm font-bold">{{ $p->title }}</h3>
                            <span class="mt-2 block text-xs text-ink-500">{{ fa_relative($p->published_at) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection

@extends('layouts.app')
@section('title', 'دستور پخت و مقاله‌ها – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        <x-ui.page-header title="دستور پخت و مقاله‌ها" subtitle="از آشپزخانهٔ آشپزهای نوش‌جان؛ رازهای غذای خانگی را یاد بگیرید." />

        <div class="mb-6 flex gap-2">
            <a href="{{ route('posts.index', ['type' => 'recipe']) }}" class="btn {{ $type === 'recipe' ? 'btn-primary' : 'btn-secondary' }} btn-sm">دستور پخت</a>
            <a href="{{ route('posts.index', ['type' => 'post']) }}" class="btn {{ $type === 'post' ? 'btn-primary' : 'btn-secondary' }} btn-sm">مقاله‌ها</a>
            <a href="{{ route('posts.index', ['type' => 'announcement']) }}" class="btn {{ $type === 'announcement' ? 'btn-primary' : 'btn-secondary' }} btn-sm">اطلاعیه‌ها</a>
        </div>

        @if ($type === 'recipe' && $featured->isNotEmpty())
            <div class="mb-10 grid gap-5 lg:grid-cols-3">
                @foreach ($featured as $post)
                    <a href="{{ $post->url() }}" class="group relative overflow-hidden rounded-3xl shadow-soft {{ $loop->first ? 'lg:col-span-2 lg:row-span-2' : '' }}">
                        <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" class="h-64 w-full object-cover transition duration-500 group-hover:scale-105 {{ $loop->first ? 'lg:h-full' : '' }}" />
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/90 via-ink-950/20 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                            <span class="badge bg-white/20 text-white ring-0 backdrop-blur">{{ $post->typeLabel() }}</span>
                            <h3 class="mt-2 text-xl font-bold {{ $loop->first ? 'lg:text-2xl' : '' }}">{{ $post->title }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if ($posts->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <a href="{{ $post->url() }}" class="card group overflow-hidden">
                        <div class="aspect-[16/9] overflow-hidden bg-sand-100">
                            <img src="{{ $post->coverUrl() }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                        </div>
                        <div class="p-4">
                            <span class="badge bg-brand-50 text-brand-700 ring-brand-100">{{ $post->typeLabel() }}</span>
                            <h3 class="mt-2 line-clamp-2 font-bold leading-6">{{ $post->title }}</h3>
                            <p class="mt-1.5 line-clamp-2 text-sm leading-6 text-ink-500">{{ $post->excerpt }}</p>
                            <div class="mt-3 flex items-center justify-between text-xs text-ink-500">
                                <span>{{ $post->author?->name }}</span>
                                <span>{{ fa_relative($post->published_at) }} · {{ fa_num($post->readingMinutes()) }} دقیقه</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        @else
            <x-ui.empty icon="document-text" title="محتوایی منتشر نشده" />
        @endif
    </div>
@endsection

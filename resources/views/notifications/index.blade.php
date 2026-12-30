@extends('layouts.app')
@section('title', 'اعلان‌ها – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="اعلان‌ها">
            <form method="post" action="{{ route('notifications.readAll') }}">@csrf<button class="btn btn-secondary btn-sm">خواندن همه</button></form>
        </x-ui.page-header>
        <div class="space-y-2">
            @forelse ($notifications as $n)
                <form method="post" action="{{ route('notifications.read', $n->id) }}" class="card flex items-start gap-3 p-4 {{ $n->read_at ? '' : 'bg-brand-50/40' }}">
                    @csrf
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $n->read_at ? 'bg-sand-100 text-ink-500' : 'bg-brand-100 text-brand-700' }}"><x-icon name="{{ $n->data['icon'] ?? 'bell' }}" class="h-5 w-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold">{{ $n->data['title'] }}</p>
                        <p class="mt-0.5 text-sm leading-6 text-ink-600">{{ $n->data['body'] }}</p>
                        <p class="mt-1 text-xs text-ink-400">{{ fa_relative($n->created_at) }}</p>
                    </div>
                    <button type="submit" class="btn btn-ghost btn-sm">باز کردن</button>
                </form>
            @empty
                <x-ui.empty icon="bell" title="اعلانی ندارید" />
            @endforelse
        </div>
        <div class="mt-6">{{ $notifications->links() }}</div>
    </div>
@endsection

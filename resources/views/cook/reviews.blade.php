@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header title="نظرات مشتریان" :subtitle="'امتیاز کلی: ' . fa_digits(number_format(auth()->user()->cookProfile->rating_avg, 1)) . ' از ' . fa_num(auth()->user()->cookProfile->rating_count) . ' نظر'" />
    <div class="space-y-3">
        @forelse ($reviews as $review)
            <div class="card p-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="avatar h-9 w-9 text-xs">{{ mb_substr($review->displayName(), 0, 1) }}</span>
                        <div><p class="text-sm font-bold">{{ $review->displayName() }}</p><p class="text-xs text-ink-500">{{ fa_relative($review->created_at) }} · {{ $review->order?->items->first()?->name }}</p></div>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="flex items-center gap-1 text-gold-600"><x-icon name="star-solid" class="h-4 w-4" />{{ fa_digits($review->rating) }}</span>
                        @if ($review->food_rating)<span>غذا {{ fa_digits($review->food_rating) }}</span>@endif
                        @if ($review->packaging_rating)<span>بسته‌بندی {{ fa_digits($review->packaging_rating) }}</span>@endif
                        <x-ui.status :status="$review->status" :label="$review->statusLabel()" />
                    </div>
                </div>
                <p class="mt-2 text-sm leading-6 text-ink-700">{{ $review->comment ?: 'بدون متن' }}</p>
                @if ($review->reply)
                    <div class="mt-3 rounded-xl bg-brand-50 p-3 text-sm text-ink-700"><span class="font-bold text-brand-800">پاسخ شما:</span> {{ $review->reply }}</div>
                @else
                    <form method="post" action="{{ route('cook.reviews.reply', $review) }}" class="mt-3 flex gap-2">
                        @csrf
                        <input type="text" name="reply" class="input" placeholder="نوشتن پاسخ…" required />
                        <button class="btn btn-secondary btn-sm">ارسال پاسخ</button>
                    </form>
                @endif
            </div>
        @empty
            <x-ui.empty icon="star" title="هنوز نظری ندارید" />
        @endforelse
    </div>
    <div class="mt-4">{{ $reviews->links() }}</div>
@endsection

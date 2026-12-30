@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header title="غذاها" subtitle="غذاهای آشپزخانهٔ خود را تعریف کنید؛ هر غذا پس از تأیید مدیر در دسترس منو قرار می‌گیرد.">
        <a href="{{ route('cook.dishes.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-5 w-5" /> غذای جدید</a>
    </x-ui.page-header>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($dishes as $dish)
            <div class="card overflow-hidden">
                <div class="flex gap-3 p-3">
                    <img src="{{ $dish->coverUrl() }}" alt="" class="h-20 w-20 shrink-0 rounded-xl object-cover" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold">{{ $dish->name }}</p>
                        <p class="text-xs text-ink-500">{{ $dish->category?->name }} · {{ fa_price($dish->price) }}</p>
                        <div class="mt-1.5 flex flex-wrap gap-1">
                            <x-ui.status :status="$dish->status" :label="['pending' => 'در انتظار تأیید', 'approved' => 'تأیید شده', 'rejected' => 'رد شده'][$dish->status] ?? $dish->status" />
                            @if ($dish->status === 'approved')<x-ui.status :status="$dish->is_active ? 'active' : 'suspended'" :label="$dish->is_active ? 'فعال' : 'پنهان'" />@endif
                        </div>
                    </div>
                </div>
                @if ($dish->status === 'rejected' && $dish->reject_reason)
                    <p class="border-t border-sand-100 px-3 py-2 text-xs text-rose-600">دلیل رد: {{ $dish->reject_reason }}</p>
                @endif
                <div class="flex items-center justify-between border-t border-sand-100 px-3 py-2">
                    <span class="text-xs text-ink-500">{{ fa_num($dish->menu_items_count) }} بار در منو · {{ fa_num($dish->sales_count) }} فروش</span>
                    <div class="flex gap-1">
                        @if ($dish->status === 'approved')
                            <form method="post" action="{{ route('cook.dishes.toggle', $dish) }}">@csrf<button class="btn btn-ghost btn-sm">{{ $dish->is_active ? 'پنهان کردن' : 'فعال کردن' }}</button></form>
                        @endif
                        <a href="{{ route('cook.dishes.edit', $dish) }}" class="btn btn-secondary btn-sm">ویرایش</a>
                        <form method="post" action="{{ route('cook.dishes.destroy', $dish) }}" data-confirm="این غذا حذف شود؟">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form>
                    </div>
                </div>
            </div>
        @empty
            <x-ui.empty icon="square-3-stack-3d" title="هنوز غذایی ثبت نکرده‌اید" text="اولین غذای خود را با عکس و توضیح اضافه کنید تا بتوانید آن را در منوی روزانه بگذارید."><a href="{{ route('cook.dishes.create') }}" class="btn btn-primary">ثبت اولین غذا</a></x-ui.empty>
        @endforelse
    </div>
@endsection

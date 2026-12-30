@extends('layouts.dashboard')
@section('dashboard-content')
    @php($dates = collect(range(0, (int) setting('menu_max_days_ahead', 7) - 1))->map(fn ($d) => today()->addDays($d)))
    <x-ui.page-header title="منو و برنامهٔ هفتگی" :subtitle="'پرس‌های ' . $dayLabel . ' را مدیریت کنید.'">
        <a href="{{ route('cook.menu.create', ['date' => $date->toDateString()]) }}" class="btn btn-primary"><x-icon name="plus" class="h-5 w-5" /> گذاشتن غذا</a>
    </x-ui.page-header>

    <div class="hide-scrollbar mb-5 flex gap-2 overflow-x-auto">
        @foreach ($dates as $d)
            <a href="{{ route('cook.menu.index', ['date' => $d->toDateString()]) }}" class="btn {{ $d->isSameDay($date) ? 'btn-primary' : 'btn-secondary' }} btn-sm shrink-0">
                {{ jalali_day_label($d) }}
            </a>
        @endforeach
    </div>

    <div class="card overflow-hidden">
        <table class="table-base">
            <thead><tr><th>غذا</th><th>بازهٔ آماده‌شدن</th><th>قیمت</th><th>پرس‌ها</th><th>وضعیت</th><th class="end-space"></th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><div class="flex items-center gap-3"><img src="{{ $item->imageUrl() }}" alt="" class="h-12 w-12 rounded-lg object-cover" /><div><p class="font-semibold">{{ $item->dish?->name }}</p>@if ($item->note)<p class="text-xs text-ink-500">{{ $item->note }}</p>@endif</div></div></td>
                        <td class="text-sm">{{ $item->windowLabel() }}</td>
                        <td class="font-bold">{{ fa_price($item->effectivePrice()) }}</td>
                        <td><span class="font-bold {{ $item->remaining() ? 'text-herb-600' : 'text-rose-600' }}">{{ fa_num($item->remaining()) }}</span> <span class="text-ink-500">از {{ fa_num($item->portions_total) }}</span><div class="mt-1 h-1.5 w-24 overflow-hidden rounded-full bg-sand-100"><div class="h-full rounded-full bg-brand-500" style="width: {{ $item->portions_total ? ($item->portions_sold / $item->portions_total * 100) : 0 }}%"></div></div></td>
                        <td><x-ui.status :status="$item->status" :label="['available' => 'قابل سفارش', 'hidden' => 'پنهان', 'sold_out' => 'تمام شد', 'ended' => 'پایان یافته'][$item->status] ?? $item->status" /></td>
                        <td>
                            <div class="flex justify-end gap-1">
                                @if ($item->status === 'available' && $item->remaining() > 0)
                                    <form method="post" action="{{ route('cook.menu.soldout', $item) }}" data-confirm="ظرفیت این غذا تکمیل شود؟">@csrf<button class="btn btn-ghost btn-sm">تمام شد</button></form>
                                @endif
                                @if ($item->status !== 'ended')
                                    <form method="post" action="{{ route('cook.menu.toggle', $item) }}">@csrf<button class="btn btn-ghost btn-sm">{{ $item->status === 'available' ? 'پنهان' : 'فعال' }}</button></form>
                                @endif
                                <a href="{{ route('cook.menu.edit', $item) }}" class="btn btn-secondary btn-sm">ویرایش</a>
                                <form method="post" action="{{ route('cook.menu.destroy', $item) }}" data-confirm="این آیتم حذف شود؟">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-sm text-ink-500">برای این روز غذایی ثبت نکرده‌اید. <a href="{{ route('cook.menu.create', ['date' => $date->toDateString()]) }}" class="link">همین حالا اضافه کنید</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($recurring->isNotEmpty())
        <h2 class="mt-8 text-lg font-bold">برنامهٔ تکرارشوندهٔ هفتگی</h2>
        <p class="mb-3 text-xs text-ink-500">این غذاها هر هفته در روزهای انتخاب‌شده به‌طور خودکار به منو اضافه می‌شوند.</p>
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ($recurring as $item)
                <div class="card flex items-center gap-3 p-3">
                    <img src="{{ $item->imageUrl() }}" alt="" class="h-12 w-12 rounded-lg object-cover" />
                    <div class="flex-1 text-sm">
                        <p class="font-bold">{{ $item->dish?->name }} <span class="text-ink-500 font-normal">· {{ fa_num($item->portions_total) }} پرس</span></p>
                        <p class="text-xs text-ink-500">{{ implode('، ', array_map(fn ($d) => \App\Support\Jalali::DAYS[$d], $item->repeat_days ?? [])) }} · {{ $item->windowLabel() }}</p>
                    </div>
                    <a href="{{ route('cook.menu.edit', $item) }}" class="btn btn-secondary btn-sm">ویرایش</a>
                    <form method="post" action="{{ route('cook.menu.destroy', $item) }}">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form>
                </div>
            @endforeach
        </div>
    @endif
@endsection

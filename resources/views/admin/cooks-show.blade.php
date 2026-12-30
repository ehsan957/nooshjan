@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header :title="$cook->kitchen_name" :subtitle="$cook->user?->name . ' · ' . ($cook->city?->name ?? '')">
        <a href="{{ route('admin.cooks.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
        @if ($cook->status === 'pending')<form method="post" action="{{ route('admin.cooks.approve', $cook) }}">@csrf<button class="btn btn-success">تأیید آشپزخانه</button></form>@endif
        @if (in_array($cook->status, ['approved', 'pending']))<form method="post" action="{{ route('admin.cooks.reject', $cook) }}" class="flex items-center gap-2">@csrf<input type="text" name="reason" class="input w-48" placeholder="دلیل رد" required /><button class="btn btn-danger">{{ $cook->status === 'approved' ? 'رد' : 'رد درخواست' }}</button></form>@endif
    </x-ui.page-header>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card p-5">
                <div class="flex flex-wrap gap-4">
                    <img src="{{ $cook->logoUrl() }}" alt="" class="h-24 w-24 rounded-3xl object-cover" />
                    <div class="flex-1">
                        <div class="flex flex-wrap gap-2">
                            <x-ui.status :status="$cook->status" :label="['pending' => 'در انتظار تأیید', 'approved' => 'تأییدشده', 'rejected' => 'ردشده', 'suspended' => 'تعلیق'][$cook->status] ?? $cook->status" />
                            <x-ui.status :status="$cook->is_open ? 'active' : 'suspended'" :label="$cook->is_open ? 'سفارش‌گیری فعال' : 'بسته'" />
                        </div>
                        <p class="mt-3 text-sm leading-6 text-ink-700">{{ $cook->bio }}</p>
                        <p class="mt-2 text-xs text-ink-500">{{ $cook->specialties }}</p>
                    </div>
                </div>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-ink-500">نشانی</dt><dd>{{ $cook->address }}</dd></div>
                    <div><dt class="text-xs text-ink-500">کد ملی</dt><dd dir="ltr" class="text-end">{{ fa_digits($cook->national_id) }}</dd></div>
                    <div><dt class="text-xs text-ink-500">شمارهٔ شبا</dt><dd dir="ltr" class="text-end">{{ fa_sheba($cook->sheba) }}</dd></div>
                    <div><dt class="text-xs text-ink-500">موبایل</dt><dd dir="ltr" class="text-end">{{ fa_digits($cook->user?->mobile) }}</dd></div>
                    <div><dt class="text-xs text-ink-500">تحویل</dt><dd>{{ implode('، ', array_map(fn ($m) => delivery_mode_label($m), $cook->delivery_modes ?? [])) }}</dd></div>
                    <div><dt class="text-xs text-ink-500">پرداخت</dt><dd>{{ implode('، ', array_map(fn ($m) => payment_method_label($m), $cook->payment_methods ?? [])) }}</dd></div>
                </dl>
                @if ($cook->reject_reason)<p class="mt-3 rounded-xl bg-rose-50 p-3 text-sm text-rose-800">دلیل: {{ $cook->reject_reason }}</p>@endif
            </div>

            <div class="card overflow-hidden">
                <h3 class="border-b border-sand-100 px-5 py-3 font-bold">غذاها</h3>
                <table class="table-base">
                    <thead><tr><th>غذا</th><th>قیمت</th><th>وضعیت</th></tr></thead>
                    <tbody>@foreach ($cook->dishes as $dish)<tr><td class="text-sm">{{ $dish->name }}</td><td class="text-sm">{{ fa_price($dish->price) }}</td><td><x-ui.status :status="$dish->status" :label="['pending' => 'در انتظار', 'approved' => 'تأیید', 'rejected' => 'رد'][$dish->status] ?? $dish->status" /></td></tr>@endforeach</tbody>
                </table>
            </div>

            <div class="card overflow-hidden">
                <h3 class="border-b border-sand-100 px-5 py-3 font-bold">نظرات</h3>
                <ul class="divide-y divide-sand-100">
                    @forelse ($cook->reviews as $review)<li class="flex items-center justify-between px-5 py-3 text-sm"><span><span class="flex items-center gap-1 text-gold-600"><x-icon name="star-solid" class="h-3.5 w-3.5" />{{ fa_digits($review->rating) }}</span> {{ $review->comment }}</span><span class="text-xs text-ink-500">{{ $review->user?->name }}</span></li>@empty<li class="px-5 py-6 text-center text-sm text-ink-500">نظری ثبت نشده.</li>@endforelse
                </ul>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card p-5">
                <h3 class="font-bold">کارمزد اختصاصی</h3>
                <p class="hint">خالی = تعرفهٔ عمومی سامانه ({{ fa_num(setting('commission_rate')) }}٪)</p>
                <form method="post" action="{{ route('admin.cooks.commission', $cook) }}" class="mt-3 flex gap-2">@csrf<input type="number" name="commission_rate" step="0.5" min="0" max="60" class="input" value="{{ $cook->commission_rate }}" placeholder="{{ setting('commission_rate') }}" /><button class="btn btn-primary">ذخیره</button></form>
            </div>
            <div class="card p-5">
                <h3 class="font-bold">مانده تسویه</h3>
                <p class="mt-2 text-2xl font-black {{ $balance['balance'] >= 0 ? 'text-herb-700' : 'text-rose-700' }}">{{ fa_price($balance['balance']) }}</p>
                <p class="text-xs text-ink-500">{{ fa_num($balance['orders_count']) }} سفارش تسویه‌نشده · {{ fa_num($cook->orders_count) }} سفارش کل</p>
                <a href="{{ route('admin.payouts.index') }}" class="btn btn-secondary btn-block mt-3 btn-sm">مدیریت تسویه‌ها</a>
            </div>
            <div class="card p-5">
                <h3 class="font-bold">اقدام‌ها</h3>
                <div class="mt-3 space-y-2">
                    @if ($cook->status === 'approved')
                        <form method="post" action="{{ route('admin.cooks.suspend', $cook) }}" data-confirm="آشپزخانه تعلیق شود؟">@csrf<input type="hidden" name="reason" value="تعلیق توسط مدیر" /><button class="btn btn-danger btn-block btn-sm">تعلیق فعالیت</button></form>
                    @elseif ($cook->status !== 'pending')
                        <form method="post" action="{{ route('admin.cooks.approve', $cook) }}">@csrf<button class="btn btn-success btn-block btn-sm">تأیید</button></form>
                    @endif
                    <a href="{{ route('cooks.show', $cook) }}" class="btn btn-secondary btn-block btn-sm">مشاهدهٔ صفحهٔ عمومی</a>
                </div>
            </div>
        </div>
    </div>
@endsection

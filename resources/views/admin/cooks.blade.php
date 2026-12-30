@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="آشپزخانه‌ها" subtitle="درخواست‌های آشپز شدن را بررسی و تأیید کنید.">
        <div class="flex gap-1">
            @foreach (['' => 'همه', 'pending' => 'در انتظار', 'approved' => 'تأییدشده', 'rejected' => 'ردشده', 'suspended' => 'تعلیق'] as $value => $label)
                <a href="{{ route('admin.cooks.index', array_filter(['status' => $value])) }}" class="btn {{ request('status') === $value || ($value === '' && ! request('status')) ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.page-header>

    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>آشپزخانه</th><th>شهر</th><th>امتیاز</th><th>سفارش</th><th>وضعیت</th><th>اقدام</th></tr></thead>
            <tbody>
                @foreach ($cooks as $cook)
                    <tr>
                        <td><div class="flex items-center gap-3"><img src="{{ $cook->logoUrl() }}" alt="" class="h-10 w-10 rounded-xl object-cover" /><div><a href="{{ route('admin.cooks.show', $cook) }}" class="font-semibold hover:text-brand-700">{{ $cook->kitchen_name }}</a><p class="text-xs text-ink-500">{{ $cook->user?->name }} · <span dir="ltr">{{ fa_digits($cook->user?->mobile) }}</span></p></div></div></td>
                        <td class="text-sm">{{ $cook->city?->name }}</td>
                        <td class="text-sm"><x-ui.rating :value="$cook->rating_avg" :count="$cook->rating_count" /></td>
                        <td class="text-sm">{{ fa_num($cook->orders_count) }}</td>
                        <td><x-ui.status :status="$cook->status" :label="['pending' => 'در انتظار تأیید', 'approved' => 'تأییدشده', 'rejected' => 'ردشده', 'suspended' => 'تعلیق'][$cook->status] ?? $cook->status" /></td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @if ($cook->status === 'pending')
                                    <form method="post" action="{{ route('admin.cooks.approve', $cook) }}">@csrf<button class="btn btn-success btn-sm">تأیید</button></form>
                                    <button type="button" class="btn btn-danger btn-sm" @click="$refs.r{{ $cook->id }}.showModal()" x-data>رد</button>
                                    <dialog x-ref="r{{ $cook->id }}" class="m-auto w-[min(92vw,420px)] rounded-3xl p-0 backdrop:bg-ink-950/50">
                                        <form method="post" action="{{ route('admin.cooks.reject', $cook) }}" class="p-5 space-y-3">@csrf<p class="font-bold">دلیل رد درخواست {{ $cook->kitchen_name }}</p><textarea name="reason" class="input" required></textarea><div class="flex gap-2"><button type="button" class="btn btn-secondary flex-1" @click="$refs.r{{ $cook->id }}.close()">انصراف</button><button class="btn btn-danger flex-1">ثبت رد</button></div></form>
                                    </dialog>
                                @elseif ($cook->status === 'approved')
                                    <button type="button" class="btn btn-ghost btn-sm text-rose-600" @click="$refs.s{{ $cook->id }}.showModal()" x-data>تعلیق</button>
                                    <dialog x-ref="s{{ $cook->id }}" class="m-auto w-[min(92vw,420px)] rounded-3xl p-0 backdrop:bg-ink-950/50">
                                        <form method="post" action="{{ route('admin.cooks.suspend', $cook) }}" class="p-5 space-y-3">@csrf<p class="font-bold">تعلیق {{ $cook->kitchen_name }}</p><textarea name="reason" class="input" required placeholder="دلیل تعلیق"></textarea><div class="flex gap-2"><button type="button" class="btn btn-secondary flex-1" @click="$refs.s{{ $cook->id }}.close()">انصراف</button><button class="btn btn-danger flex-1">تعلیق</button></div></form>
                                    </dialog>
                                @else
                                    <form method="post" action="{{ route('admin.cooks.approve', $cook) }}">@csrf<button class="btn btn-success btn-sm">تأیید مجدد</button></form>
                                @endif
                                <a href="{{ route('admin.cooks.show', $cook) }}" class="btn btn-secondary btn-sm">مشاهده</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $cooks->links() }}</div>
    </div>
@endsection

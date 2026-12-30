@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="پیک‌ها" subtitle="درخواست‌های پیک شدن را بررسی کنید.">
        <div class="flex gap-1">
            @foreach (['' => 'همه', 'pending' => 'در انتظار', 'approved' => 'تأییدشده', 'rejected' => 'ردشده'] as $value => $label)
                <a href="{{ route('admin.couriers.index', array_filter(['status' => $value])) }}" class="btn {{ request('status') === $value || ($value === '' && ! request('status')) ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>پیک</th><th>وسیله</th><th>شهر</th><th>وضعیت کار</th><th>تحویل</th><th>وضعیت</th><th>اقدام</th></tr></thead>
            <tbody>
                @foreach ($couriers as $courier)
                    <tr>
                        <td><div class="flex items-center gap-3"><span class="avatar h-9 w-9 text-xs">{{ $courier->user?->initials() }}</span><div><p class="font-semibold">{{ $courier->user?->name }}</p><p class="text-xs text-ink-500" dir="ltr">{{ fa_digits($courier->user?->mobile) }} · کد ملی {{ fa_digits($courier->national_id) }}</p></div></div></td>
                        <td class="text-sm">{{ $courier->vehicleLabel() }}@if ($courier->plate_number) · {{ $courier->plate_number }}@endif</td>
                        <td class="text-sm">{{ $courier->city?->name }}</td>
                        <td><span class="badge {{ $courier->is_on_duty ? 'bg-herb-50 text-herb-700 ring-herb-200' : 'bg-sand-100 text-ink-600 ring-sand-200' }}">{{ $courier->is_on_duty ? 'حاضر به کار' : 'غیرفعال' }}</span></td>
                        <td class="text-sm">{{ fa_num($courier->deliveries_count) }}</td>
                        <td><x-ui.status :status="$courier->status" :label="['pending' => 'در انتظار تأیید', 'approved' => 'تأییدشده', 'rejected' => 'ردشده', 'suspended' => 'تعلیق'][$courier->status] ?? $courier->status" /></td>
                        <td>
                            <div class="flex gap-1">
                                @if ($courier->status === 'pending')
                                    <form method="post" action="{{ route('admin.couriers.approve', $courier) }}">@csrf<button class="btn btn-success btn-sm">تأیید</button></form>
                                @else
                                    <form method="post" action="{{ route('admin.couriers.approve', $courier) }}">@csrf<button class="btn btn-ghost btn-sm">تأیید مجدد</button></form>
                                @endif
                                @if ($courier->status !== 'rejected')
                                    <form method="post" action="{{ route('admin.couriers.reject', $courier) }}" class="flex items-center gap-1">@csrf<input type="text" name="reason" class="input w-28 py-1.5 text-xs" placeholder="دلیل رد" required /><button class="btn btn-danger btn-sm">رد</button></form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $couriers->links() }}</div>
    </div>
@endsection

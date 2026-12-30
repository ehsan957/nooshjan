@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="تسویه‌های آشپزخانه‌ها" :subtitle="'جمع درخواست‌های در انتظار: ' . fa_price($pendingTotal)">
        <div class="flex gap-1">@foreach (['' => 'همه', 'pending' => 'در انتظار', 'paid' => 'پرداخت‌شده', 'rejected' => 'ردشده'] as $v => $l)<a href="{{ route('admin.payouts.index', array_filter(['status' => $v])) }}" class="btn {{ request('status') === $v || ($v === '' && ! request('status')) ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $l }}</a>@endforeach</div>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>آشپزخانه</th><th>مبلغ</th><th>شبا / کارت</th><th>سفارش‌ها</th><th>درخواست</th><th>وضعیت</th><th>اقدام</th></tr></thead>
            <tbody>
                @foreach ($payouts as $payout)
                    <tr>
                        <td class="text-sm font-semibold">{{ $payout->cook?->kitchen_name }}<div class="text-xs font-normal text-ink-500">{{ $payout->cook?->user?->name }}</div></td>
                        <td class="font-bold">{{ fa_price($payout->amount) }}</td>
                        <td class="text-xs" dir="ltr">{{ fa_digits($payout->sheba ?: $payout->card_number ?: '—') }}</td>
                        <td class="text-sm">{{ fa_num($payout->orders_count) }}</td>
                        <td class="text-xs text-ink-500">{{ fa_datetime($payout->created_at) }}</td>
                        <td><x-ui.status :status="$payout->status" :label="$payout->statusLabel()" /></td>
                        <td>
                            @if ($payout->status === 'pending')
                                <div class="flex flex-wrap items-center gap-1">
                                    <form method="post" action="{{ route('admin.payouts.paid', $payout) }}" class="flex items-center gap-1">@csrf<input type="text" name="note" class="input w-28 py-1.5 text-xs" placeholder="شمارهٔ پیگیری" /><button class="btn btn-success btn-sm">پرداخت شد</button></form>
                                    <form method="post" action="{{ route('admin.payouts.reject', $payout) }}" class="flex items-center gap-1">@csrf<input type="text" name="reason" class="input w-28 py-1.5 text-xs" placeholder="دلیل رد" required /><button class="btn btn-danger btn-sm">رد</button></form>
                                </div>
                            @elseif ($payout->note)
                                <span class="text-xs text-ink-500">{{ $payout->note }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $payouts->links() }}</div>
    </div>
@endsection

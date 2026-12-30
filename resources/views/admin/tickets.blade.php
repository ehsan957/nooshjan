@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="تیکت‌های پشتیبانی">
        <div class="flex gap-1">@foreach (['' => 'همه', 'open' => 'در انتظار پاسخ', 'answered' => 'پاسخ‌داده‌شده', 'closed' => 'بسته'] as $v => $l)<a href="{{ route('admin.tickets.index', array_filter(['status' => $v])) }}" class="btn {{ request('status') === $v || ($v === '' && ! request('status')) ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $l }}</a>@endforeach</div>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>شماره</th><th>موضوع</th><th>کاربر</th><th>دسته</th><th>آخرین به‌روزرسانی</th><th>وضعیت</th></tr></thead>
            <tbody>
                @foreach ($tickets as $ticket)
                    <tr>
                        <td><a href="{{ route('admin.tickets.show', $ticket) }}" class="font-mono text-xs" dir="ltr">{{ fa_digits($ticket->number) }}</a></td>
                        <td class="text-sm font-semibold">{{ $ticket->subject }}</td>
                        <td class="text-sm">{{ $ticket->user?->name }}</td>
                        <td class="text-sm">{{ $ticket->categoryLabel() }}</td>
                        <td class="text-xs text-ink-500">{{ fa_relative($ticket->last_reply_at ?? $ticket->created_at) }}</td>
                        <td><x-ui.status :status="$ticket->status" :label="$ticket->statusLabel()" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $tickets->links() }}</div>
    </div>
@endsection

@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="گزارش‌های کاربران" subtitle="گزارش‌های مربوط به غذا، آشپزخانه یا نظر را بررسی کنید.">
        <div class="flex gap-1">@foreach (['' => 'همه', 'open' => 'باز', 'resolved' => 'بررسی‌شده', 'dismissed' => 'ردشده'] as $v => $l)<a href="{{ route('admin.reports.index', array_filter(['status' => $v])) }}" class="btn {{ request('status') === $v || ($v === '' && ! request('status')) ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $l }}</a>@endforeach</div>
    </x-ui.page-header>
    <div class="space-y-3">
        @forelse ($reports as $report)
            <div class="card p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm"><span class="badge bg-sand-100 text-ink-700 ring-sand-200">{{ $report->subjectLabel() }}</span> <span class="badge bg-rose-50 text-rose-700 ring-rose-200">{{ $report->reasonLabel() }}</span></p>
                        <p class="mt-2 text-sm leading-6 text-ink-700">{{ $report->details ?: 'بدون توضیح' }}</p>
                        <p class="mt-1 text-xs text-ink-500">گزارش‌دهنده: {{ $report->reporter?->name }} · {{ fa_datetime($report->created_at) }}</p>
                    </div>
                    <x-ui.status :status="$report->status" :label="$report->statusLabel()" />
                </div>
                @if ($report->status === 'open')
                    <form method="post" action="{{ route('admin.reports.resolve', $report) }}" class="mt-3 flex flex-wrap items-center gap-2">@csrf<input type="text" name="note" class="input w-64" placeholder="یادداشت بررسی" /><button name="action" value="resolve" class="btn btn-success btn-sm">بررسی شد</button><button name="action" value="dismiss" class="btn btn-secondary btn-sm">بی‌اساس</button></form>
                @elseif ($report->resolution_note)
                    <p class="mt-2 text-xs text-ink-500">یادداشت: {{ $report->resolution_note }}</p>
                @endif
            </div>
        @empty
            <x-ui.empty icon="flag" title="گزارشی وجود ندارد" />
        @endforelse
    </div>
    <div class="mt-4">{{ $reports->links() }}</div>
@endsection

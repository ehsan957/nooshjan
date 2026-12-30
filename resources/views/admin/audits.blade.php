@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="گزارش فعالیت‌ها" subtitle="همهٔ اقدام‌های مدیران و رویدادهای مهم سامانه ثبت می‌شود.">
        <form method="get"><input type="search" name="q" value="{{ request('q') }}" placeholder="جستجو در اقدام‌ها…" class="input w-56" /></form>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>زمان</th><th>انجام‌دهنده</th><th>اقدام</th><th>موضوع</th><th>جزئیات</th><th>IP</th></tr></thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td class="text-xs text-ink-500 whitespace-nowrap">{{ fa_datetime($log->created_at) }}</td>
                        <td class="text-sm">{{ $log->actor?->name ?? 'سامانه' }}</td>
                        <td><span dir="ltr" class="rounded-lg bg-sand-100 px-2 py-0.5 font-mono text-xs">{{ $log->action }}</span></td>
                        <td class="text-xs text-ink-500">{{ $log->subject_type ? class_basename($log->subject_type) : '—' }} #{{ $log->subject_id }}</td>
                        <td class="max-w-xs text-xs"><pre class="whitespace-pre-wrap break-words leading-5 text-ink-600">{{ json_encode($log->new_values ?? $log->old_values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre></td>
                        <td class="text-xs text-ink-500" dir="ltr">{{ $log->ip }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $logs->links() }}</div>
    </div>
@endsection

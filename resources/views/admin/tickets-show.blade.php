@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header :title="'تیکت ' . fa_digits($ticket->number)" :subtitle="$ticket->subject . ' · ' . $ticket->user?->name">
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
        @unless ($ticket->status === 'closed')<form method="post" action="{{ route('admin.tickets.close', $ticket) }}">@csrf<button class="btn btn-secondary">بستن تیکت</button></form>@endunless
    </x-ui.page-header>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <div class="card divide-y divide-sand-100">
                @foreach ($ticket->messages as $message)
                    <div class="flex gap-3 p-4 {{ $message->is_staff ? 'bg-brand-50/40' : '' }}">
                        <span class="avatar h-9 w-9 text-xs">{{ $message->user?->initials() ?? '؟' }}</span>
                        <div class="min-w-0 flex-1"><p class="text-xs text-ink-500">{{ $message->is_staff ? 'پشتیبانی' : $message->user?->name }} · {{ fa_datetime($message->created_at) }}</p><p class="mt-1 whitespace-pre-line text-sm leading-6 text-ink-800">{{ $message->body }}</p></div>
                    </div>
                @endforeach
            </div>
            <form method="post" action="{{ route('admin.tickets.reply', $ticket) }}" class="card space-y-2 p-4">
                @csrf
                <textarea name="body" rows="3" class="input" placeholder="پاسخ پشتیبانی…" required></textarea>
                <button class="btn btn-primary">ارسال پاسخ</button>
            </form>
        </div>
        <div class="card h-fit space-y-2 p-5 text-sm">
            <p class="text-xs text-ink-500">اطلاعات</p>
            <p><strong>کاربر:</strong> {{ $ticket->user?->name }} · <span dir="ltr">{{ fa_digits($ticket->user?->mobile) }}</span></p>
            <p><strong>دسته:</strong> {{ $ticket->categoryLabel() }}</p>
            <p><strong>وضعیت:</strong> <x-ui.status :status="$ticket->status" :label="$ticket->statusLabel()" /></p>
            @if ($ticket->order)
                <p class="text-xs text-ink-500">سفارش مرتبط: <a href="{{ route('admin.orders.show', $ticket->order) }}" class="link" dir="ltr">{{ fa_digits($ticket->order->number) }}</a></p>
            @endif
        </div>
    </div>
@endsection

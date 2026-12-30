@extends('layouts.app')
@section('title', 'درخواست '.$ticket->number)
@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <a href="{{ route('tickets.index') }}" class="text-xs text-ink-500 hover:text-brand-700">→ همهٔ درخواست‌ها</a>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-extrabold">{{ $ticket->subject }}</h1>
                <p class="text-xs text-ink-500">{{ $ticket->number }} · {{ $ticket->categoryLabel() }} · {{ fa_datetime($ticket->created_at) }}</p>
            </div>
            <x-ui.status :status="$ticket->status" :label="$ticket->statusLabel()" />
        </div>

        <div class="card mt-5 divide-y divide-sand-100">
            @foreach ($ticket->messages as $message)
                <div class="flex gap-3 p-4 {{ $message->is_staff ? 'bg-brand-50/40' : '' }}">
                    <span class="avatar h-9 w-9 text-xs">{{ $message->user?->initials() ?? '؟' }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-ink-500">{{ $message->is_staff ? 'پشتیبانی نوش‌جان' : ($message->user?->name ?? 'شما') }} · {{ fa_datetime($message->created_at) }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-6 text-ink-800">{{ $message->body }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        @unless ($ticket->status === 'closed')
            <form method="post" action="{{ route('tickets.reply', $ticket) }}" class="card mt-4 flex gap-2 p-3">
                @csrf
                <input type="text" name="body" class="input" placeholder="پیام خود را بنویسید…" required />
                <button type="submit" class="btn btn-primary"><x-icon name="paper-airplane" class="h-5 w-5" /></button>
            </form>
        @endunless
    </div>
@endsection

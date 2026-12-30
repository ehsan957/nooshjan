@extends('layouts.app')
@section('title', 'پشتیبانی – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="درخواست‌های پشتیبانی"><a href="{{ route('tickets.create') }}" class="btn btn-primary"><x-icon name="plus" class="h-5 w-5" /> درخواست جدید</a></x-ui.page-header>
        <div class="space-y-3">
            @forelse ($tickets as $ticket)
                <a href="{{ route('tickets.show', $ticket) }}" class="card flex items-center justify-between gap-3 p-4 hover:shadow-lift">
                    <div>
                        <p class="font-bold">{{ $ticket->subject }}</p>
                        <p class="text-xs text-ink-500">{{ $ticket->number }} · {{ $ticket->categoryLabel() }} · {{ fa_relative($ticket->last_reply_at ?? $ticket->created_at) }}</p>
                    </div>
                    <x-ui.status :status="$ticket->status" :label="$ticket->statusLabel()" />
                </a>
            @empty
                <x-ui.empty icon="lifebuoy" title="درخواستی ثبت نشده" text="اگر مشکلی با سفارش، پرداخت یا حسابتان دارید، اینجا بنویسید."><a href="{{ route('tickets.create') }}" class="btn btn-primary">درخواست جدید</a></x-ui.empty>
            @endforelse
        </div>
    </div>
@endsection

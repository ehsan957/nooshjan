@extends('layouts.app')
@section('title', $title)
@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-extrabold">{{ $title }}</h1>
        @if ($text)
            <div class="prose prose-rtl mt-6 max-w-none prose-headings:font-bold">{!! $text !!}</div>
        @else
            <div class="card mt-6 p-8 text-sm leading-7 text-ink-600">این صفحه به‌زودی تکمیل می‌شود. برای اطلاعات بیشتر با پشتیبانی تماس بگیرید: {{ setting('support_phone') }}</div>
        @endif
    </div>
@endsection

@extends('layouts.app')
@section('title', 'صفحه پیدا نشد')
@section('content')
    <div class="mx-auto max-w-xl px-4 py-24 text-center">
        <p class="text-7xl font-black text-brand-200">۴۰۴</p>
        <h1 class="mt-4 text-2xl font-extrabold">صفحه‌ای که دنبالش بودید پیدا نشد</h1>
        <p class="mt-2 text-sm leading-6 text-ink-600">شاید آدرس تغییر کرده باشد یا این غذا دیگر در منو نباشد.</p>
        <a href="{{ route('explore') }}" class="btn btn-primary mt-6">دیدن غذاهای امروز</a>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'خطای سرور')
@section('content')
    <div class="mx-auto max-w-xl px-4 py-24 text-center">
        <p class="text-7xl font-black text-brand-200">۵۰۰</p>
        <h1 class="mt-4 text-2xl font-extrabold">مشکلی پیش آمد</h1>
        <p class="mt-2 text-sm leading-6 text-ink-600">لطفاً چند لحظه بعد دوباره تلاش کنید. اگر مشکل ادامه داشت با پشتیبانی تماس بگیرید: {{ setting('support_phone') }}</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-6">بازگشت به خانه</a>
    </div>
@endsection

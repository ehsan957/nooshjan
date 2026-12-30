@extends('layouts.app')
@section('title', 'دسترسی غیرمجاز')
@section('content')
    <div class="mx-auto max-w-xl px-4 py-24 text-center">
        <p class="text-7xl font-black text-brand-200">۴۰۳</p>
        <h1 class="mt-4 text-2xl font-extrabold">دسترسی غیرمجاز</h1>
        <p class="mt-2 text-sm leading-6 text-ink-600">{{ $exception->getMessage() ?: 'شما اجازهٔ دسترسی به این صفحه را ندارید.' }}</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-6">بازگشت به خانه</a>
    </div>
@endsection

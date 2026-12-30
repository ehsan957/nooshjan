@extends('layouts.auth')
@section('title', 'تکمیل ثبت‌نام – نوش‌جان')
@section('content')
    <h1 class="text-2xl font-extrabold">حساب خود را کامل کنید</h1>
    <p class="mt-1.5 text-sm text-ink-500">کد ارسال‌شده به <span dir="ltr" class="font-bold text-ink-800">{{ fa_digits($mobile) }}</span> را وارد کنید و نام و رمز عبور انتخاب کنید.</p>

    <form method="post" action="{{ route('register.store') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="mobile" value="{{ $mobile }}" />
        <div>
            <label class="label" for="code">کد تأیید</label>
            <input id="code" type="text" name="code" dir="ltr" inputmode="numeric" maxlength="5" class="input text-center font-mono text-2xl font-bold tracking-[0.5em] @error('code') input-error @enderror" value="{{ old('code') }}" required />
            <x-ui.error for="code" />
        </div>
        <div>
            <label class="label" for="name">نام و نام خانوادگی</label>
            <input id="name" type="text" name="name" class="input @error('name') input-error @enderror" value="{{ old('name') }}" required />
            <x-ui.error for="name" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="password">رمز عبور</label>
                <input id="password" type="password" name="password" class="input @error('password') input-error @enderror" required />
                <x-ui.error for="password" />
            </div>
            <div>
                <label class="label" for="password_confirmation">تکرار رمز عبور</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" required />
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-block">ساخت حساب و ورود</button>
    </form>
@endsection

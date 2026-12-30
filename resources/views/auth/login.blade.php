@extends('layouts.auth')
@section('title', 'ورود – نوش‌جان')
@section('content')
    <h1 class="text-2xl font-extrabold">ورود به حساب</h1>
    <p class="mt-1.5 text-sm text-ink-500">با شمارهٔ موبایل و رمز عبور وارد شوید.</p>

    <form method="post" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="label" for="mobile">شمارهٔ موبایل</label>
            <input id="mobile" type="tel" name="mobile" dir="ltr" class="input text-end @error('mobile') input-error @enderror" value="{{ old('mobile') }}" placeholder="09xxxxxxxxx" required />
            <x-ui.error for="mobile" />
        </div>
        <div>
            <label class="label" for="password">رمز عبور</label>
            <input id="password" type="password" name="password" class="input @error('password') input-error @enderror" required />
            <x-ui.error for="password" />
        </div>
        <label class="flex items-center gap-2 text-sm text-ink-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-sand-300 text-brand-600 focus:ring-brand-500" /> مرا به خاطر بسپار
        </label>
        <button type="submit" class="btn btn-primary btn-lg btn-block">ورود</button>
    </form>

    <div class="my-6 flex items-center gap-3 text-xs text-ink-400"><span class="h-px flex-1 bg-sand-200"></span> یا <span class="h-px flex-1 bg-sand-200"></span></div>

    <a href="{{ route('login.otp') }}" class="btn btn-secondary btn-block"><x-icon name="key" class="h-5 w-5" /> ورود با کد یکبارمصرف</a>

    <p class="mt-6 text-center text-sm text-ink-600">حساب ندارید؟ <a href="{{ route('register') }}" class="link">ثبت‌نام کنید</a></p>
@endsection

@extends('layouts.auth')
@section('title', 'ثبت‌نام – نوش‌جان')
@section('content')
    <h1 class="text-2xl font-extrabold">ساخت حساب جدید</h1>
    <p class="mt-1.5 text-sm text-ink-500">شمارهٔ موبایل خود را وارد کنید تا کد تأیید پیامک شود.</p>

    <form method="post" action="{{ route('register.send') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="label" for="mobile">شمارهٔ موبایل</label>
            <input id="mobile" type="tel" name="mobile" dir="ltr" class="input text-end @error('mobile') input-error @enderror" value="{{ old('mobile') }}" placeholder="09xxxxxxxxx" required />
            <x-ui.error for="mobile" />
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-block">دریافت کد تأیید</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-600">قبلاً ثبت‌نام کرده‌اید؟ <a href="{{ route('login') }}" class="link">وارد شوید</a></p>
@endsection

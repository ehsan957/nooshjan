@extends('layouts.auth')
@section('title', 'ورود با کد یکبارمصرف – نوش‌جان')
@section('content')
    <h1 class="text-2xl font-extrabold">ورود با کد یکبارمصرف</h1>
    <p class="mt-1.5 text-sm text-ink-500">شمارهٔ موبایل خود را وارد کنید تا کد ورود برایتان پیامک شود.</p>

    <form method="post" action="{{ route('login.otp.send') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="label" for="mobile">شمارهٔ موبایل</label>
            <input id="mobile" type="tel" name="mobile" dir="ltr" class="input text-end @error('mobile') input-error @enderror" value="{{ old('mobile') }}" placeholder="09xxxxxxxxx" required />
            <x-ui.error for="mobile" />
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-block">دریافت کد</button>
    </form>

    <div class="my-6 flex items-center gap-3 text-xs text-ink-400"><span class="h-px flex-1 bg-sand-200"></span> یا <span class="h-px flex-1 bg-sand-200"></span></div>
    <a href="{{ route('login') }}" class="btn btn-secondary btn-block">ورود با رمز عبور</a>
@endsection

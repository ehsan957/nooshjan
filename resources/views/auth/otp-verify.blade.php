@extends('layouts.auth')
@section('title', 'تأیید کد – نوش‌جان')
@section('content')
    <button type="button" class="mb-6 text-sm text-ink-500 hover:text-brand-700" onclick="history.back()">→ بازگشت</button>
    <h1 class="text-2xl font-extrabold">کد پیامک‌شده را وارد کنید</h1>
    <p class="mt-1.5 text-sm text-ink-500">کد ۵ رقمی به شمارهٔ <span dir="ltr" class="font-bold text-ink-800">{{ fa_digits($mobile) }}</span> ارسال شد.</p>

    <form method="post" action="{{ route('login.otp.check') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="mobile" value="{{ $mobile }}" />
        <div>
            <label class="label" for="code">کد تأیید</label>
            <input id="code" type="text" name="code" dir="ltr" inputmode="numeric" maxlength="5" class="input text-center font-mono text-2xl font-bold tracking-[0.5em] @error('code') input-error @enderror" required autofocus />
            <x-ui.error for="code" />
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-block">ورود</button>
    </form>

    <form method="post" action="{{ route('login.otp.send') }}" class="mt-4">
        @csrf
        <input type="hidden" name="mobile" value="{{ $mobile }}" />
        <button type="submit" class="btn btn-ghost btn-sm btn-block">ارسال دوبارهٔ کد</button>
    </form>
@endsection

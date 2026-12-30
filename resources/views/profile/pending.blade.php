@extends('layouts.app')
@section('title', 'در انتظار تأیید – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
        @include('partials.flash')
        <div class="card p-8 text-center">
            <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-amber-50 text-amber-600"><x-icon name="clock" class="h-10 w-10" /></span>
            @if (! $profile)
                <h1 class="mt-5 text-2xl font-extrabold">هنوز درخواستی ثبت نشده</h1>
                <p class="mt-2 text-sm text-ink-500">برای شروع، فرم درخواست را تکمیل کنید.</p>
                <a href="{{ route($role === 'cook' ? 'become-cook' : 'become-courier') }}" class="btn btn-primary btn-lg mt-6">ثبت درخواست {{ $role === 'cook' ? 'آشپز' : 'پیک' }}</a>
            @elseif ($profile->status === 'rejected')
                <h1 class="mt-5 text-2xl font-extrabold text-rose-700">درخواست شما تأیید نشد</h1>
                <p class="mt-2 text-sm text-ink-600">دلیل: {{ $profile->reject_reason }}</p>
                <p class="mt-1 text-xs text-ink-500">برای پیگیری با پشتیبانی تماس بگیرید: {{ setting('support_phone') }}</p>
            @elseif ($profile->status === 'suspended')
                <h1 class="mt-5 text-2xl font-extrabold text-rose-700">فعالیت شما تعلیق شده است</h1>
                <p class="mt-2 text-sm text-ink-600">دلیل: {{ $profile->reject_reason }}</p>
                <p class="mt-1 text-xs text-ink-500">برای پیگیری با پشتیبانی تماس بگیرید: {{ setting('support_phone') }}</p>
            @else
                <h1 class="mt-5 text-2xl font-extrabold">درخواست شما در حال بررسی است</h1>
                <p class="mt-2 text-sm leading-6 text-ink-500">کارشناسان ما اطلاعات «{{ $profile->kitchen_name ?? 'شما' }}» را بررسی می‌کنند و نتیجه از طریق اعلان و پیامک به شما می‌رسد. معمولاً کمتر از ۲۴ ساعت طول می‌کشد.</p>
                <div class="mt-6 rounded-2xl bg-sand-50 p-4 text-start text-sm">
                    <p class="font-bold">مشخصات ثبت‌شده:</p>
                    <p class="mt-1 text-ink-600">{{ $profile->kitchen_name ?? '' }} · کد ملی {{ fa_digits($profile->national_id) }} · شبا {{ fa_sheba($profile->sheba) }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection

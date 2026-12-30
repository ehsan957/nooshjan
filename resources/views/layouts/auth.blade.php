<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ورود – نوش‌جان')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sand-50">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-brand-600 lg:block">
            <img src="{{ $cover ?? '' }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-60" onerror="this.remove()" />
            <div class="absolute inset-0 bg-gradient-to-t from-brand-900/90 to-brand-700/40"></div>
            <div class="relative flex h-full flex-col justify-between p-12 text-white">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-extrabold">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-brand-600"><x-icon name="soup" class="h-6 w-6" /></span>
                    {{ config('nooshjan.name') }}
                </a>
                <div>
                    <h2 class="text-4xl font-black leading-tight">هر پرس، یک خاطرهٔ خانگی</h2>
                    <p class="mt-4 max-w-md text-lg text-white/85">{{ config('nooshjan.tagline') }}. آشپزها پرس‌های امروز را می‌گذارند؛ شما سفارش می‌دهید و گرم تحویل می‌گیرید.</p>
                    <div class="mt-8 flex gap-6 text-sm text-white/80">
                        <span><strong class="block text-2xl">+{{ fa_num(50) }}</strong> آشپزخانه</span>
                        <span><strong class="block text-2xl">+{{ fa_num(120) }}</strong> غذای خانگی</span>
                        <span><strong class="block text-2xl">{{ fa_num(30) }} دقیقه</strong> میانگین آماده‌سازی</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col px-6 py-10 sm:px-12">
            <div class="mb-8 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-extrabold lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white"><x-icon name="soup" class="h-5 w-5" /></span>
                    {{ config('nooshjan.name') }}
                </a>
                <a href="{{ route('home') }}" class="text-sm text-ink-500 hover:text-brand-700">بازگشت به فروشگاه</a>
            </div>
            <div class="mx-auto w-full max-w-md">
                @include('partials.flash')
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>

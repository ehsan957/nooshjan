@php
    $user = auth()->user();
    $role = $role ?? ($user->isAdmin() && request()->routeIs('admin.*') ? 'admin' : ($user->isAdmin() && request()->routeIs('cook.*') ? 'cook' : (request()->routeIs('courier.*') ? 'courier' : ($user->cookProfile && request()->routeIs('cook.*') ? 'cook' : ($user->isAdmin() ? 'admin' : 'cook')))));
    $groups = [
        'cook' => [
            ['label' => 'داشبورد', 'route' => 'cook.dashboard', 'icon' => 'squares-2x2'],
            ['label' => 'منوی امروز و برنامهٔ هفتگی', 'route' => 'cook.menu.index', 'icon' => 'calendar'],
            ['label' => 'غذاها', 'route' => 'cook.dishes.index', 'icon' => 'square-3-stack-3d'],
            ['label' => 'سفارش‌ها', 'route' => 'cook.orders.index', 'icon' => 'receipt-percent'],
            ['label' => 'نظرات مشتریان', 'route' => 'cook.reviews.index', 'icon' => 'star'],
            ['label' => 'تسویهٔ حساب', 'route' => 'cook.payouts.index', 'icon' => 'banknotes'],
            ['label' => 'تنظیمات آشپزخانه', 'route' => 'cook.profile.edit', 'icon' => 'cog-6-tooth'],
        ],
        'courier' => [
            ['label' => 'داشبورد', 'route' => 'courier.dashboard', 'icon' => 'squares-2x2'],
            ['label' => 'مأموریت‌ها', 'route' => 'courier.orders.index', 'icon' => 'truck'],
        ],
        'admin' => [
            ['header' => 'مرور'],
            ['label' => 'داشبورد', 'route' => 'admin.dashboard', 'icon' => 'squares-2x2'],
            ['header' => 'عملیات'],
            ['label' => 'سفارش‌ها', 'route' => 'admin.orders.index', 'icon' => 'receipt-percent'],
            ['label' => 'آشپزخانه‌ها', 'route' => 'admin.cooks.index', 'icon' => 'fire'],
            ['label' => 'پیک‌ها', 'route' => 'admin.couriers.index', 'icon' => 'truck'],
            ['label' => 'کاربران', 'route' => 'admin.users.index', 'icon' => 'users'],
            ['label' => 'غذاها', 'route' => 'admin.dishes.index', 'icon' => 'square-3-stack-3d'],
            ['label' => 'تسویه‌ها', 'route' => 'admin.payouts.index', 'icon' => 'banknotes'],
            ['header' => 'مالی و بازاریابی'],
            ['label' => 'کدهای تخفیف', 'route' => 'admin.coupons.index', 'icon' => 'ticket'],
            ['header' => 'محتوا'],
            ['label' => 'مقالات و دستور پخت', 'route' => 'admin.posts.index', 'icon' => 'document-text'],
            ['label' => 'بنرها', 'route' => 'admin.banners.index', 'icon' => 'photo'],
            ['header' => 'پشتیبانی'],
            ['label' => 'نظرات', 'route' => 'admin.reviews.index', 'icon' => 'star'],
            ['label' => 'گزارش‌ها', 'route' => 'admin.reports.index', 'icon' => 'flag'],
            ['label' => 'تیکت‌ها', 'route' => 'admin.tickets.index', 'icon' => 'chat-bubble-left-right'],
            ['header' => 'پیکربندی'],
            ['label' => 'دسته‌بندی‌ها', 'route' => 'admin.categories.index', 'icon' => 'queue-list'],
            ['label' => 'شهرها', 'route' => 'admin.cities.index', 'icon' => 'map'],
            ['label' => 'تنظیمات سامانه', 'route' => 'admin.settings.edit', 'icon' => 'cog-6-tooth'],
            ['label' => 'گزارش فعالیت‌ها', 'route' => 'admin.audits.index', 'icon' => 'clipboard-document-list'],
        ],
    ];
    $items = $groups[$role] ?? [];
@endphp
@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
        <div class="grid gap-6 lg:grid-cols-[260px_1fr]">
            <aside class="lg:sticky lg:top-20 lg:self-start">
                <div class="card p-3">
                    <div class="mb-3 flex items-center gap-3 border-b border-sand-200 px-2 pb-3">
                        <span class="avatar h-10 w-10">{{ $user->initials() }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ $role === 'cook' ? $user->cookProfile?->kitchen_name : $user->name }}</p>
                            <p class="text-xs text-ink-500">{{ config("nooshjan.roles.$role") }}</p>
                        </div>
                    </div>
                    <nav class="hide-scrollbar flex gap-1 overflow-x-auto lg:flex-col">
                        @foreach ($items as $item)
                            @if (isset($item['header']))
                                <p class="hidden px-3 pt-3 pb-1 text-[11px] font-bold tracking-wide text-ink-400 lg:block">{{ $item['header'] }}</p>
                            @else
                                <a href="{{ route($item['route']) }}" class="nav-item whitespace-nowrap {{ request()->routeIs($item['route']) || (str_ends_with($item['route'], '.index') && request()->routeIs(str_replace('.index', '.*', $item['route']))) ? 'nav-item-active' : '' }}">
                                    <x-icon name="{{ $item['icon'] }}" class="h-5 w-5" />
                                    <span class="hidden lg:inline">{{ $item['label'] }}</span>
                                </a>
                            @endif
                        @endforeach
                        @if ($role === 'cook' && $user->cookProfile)
                            <div class="mt-3 hidden border-t border-sand-200 px-3 pt-3 lg:block">
                                <p class="text-[11px] font-bold text-ink-400">وضعیت سفارش‌گیری</p>
                                <form method="post" action="{{ route('cook.profile.toggleOpen') }}" class="mt-2">
                                    @csrf
                                    <button type="submit" class="btn {{ $user->cookProfile->is_open ? 'btn-secondary' : 'btn-success' }} btn-sm btn-block">
                                        <x-icon name="{{ $user->cookProfile->is_open ? 'pause' : 'play' }}" class="h-4 w-4" />
                                        {{ $user->cookProfile->is_open ? 'تعطیل کردن موقت' : 'شروع سفارش‌گیری' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </nav>
                </div>
            </aside>

            <div class="min-w-0">
                @include('partials.flash')
                @yield('dashboard-content')
            </div>
        </div>
    </div>
@endsection

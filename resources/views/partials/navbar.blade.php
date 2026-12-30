@php
    $user = auth()->user();
    $unread = $user ? $user->unreadNotifications()->count() : 0;
    $cartCount = $user ? $user->cartItems()->sum('qty') : \App\Models\CartItem::query()->whereNull('user_id')->where('session_id', session()->getId())->sum('qty');
@endphp
<header class="sticky top-0 z-40 border-b border-sand-200/70 bg-white/85 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-600 text-white shadow-sm"><x-icon name="soup" class="h-6 w-6" /></span>
            <span class="hidden flex-col leading-tight sm:flex">
                <span class="text-base font-extrabold text-ink-900">{{ config('nooshjan.name') }}</span>
                <span class="text-[11px] text-ink-500">{{ config('nooshjan.tagline') }}</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 md:flex">
            <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'nav-item-active' : '' }}">خانه</a>
            <a href="{{ route('explore') }}" class="nav-item {{ request()->routeIs('explore') ? 'nav-item-active' : '' }}">غذاهای امروز</a>
            <a href="{{ route('explore', ['sort' => 'rating']) }}" class="nav-item">آشپزخانه‌ها</a>
            <a href="{{ route('posts.index') }}" class="nav-item {{ request()->routeIs('posts.*') ? 'nav-item-active' : '' }}">دستور پخت</a>
        </nav>

        <form action="{{ route('explore') }}" method="get" class="me-auto hidden w-full max-w-xs lg:block">
            <div class="relative">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="جستجوی غذا یا آشپزخانه…" class="input ps-10 pe-3 py-2 text-sm" />
            </div>
        </form>

        <div class="ms-auto flex items-center gap-1 lg:ms-0">
            <a href="{{ route('cart.index') }}" class="icon-btn relative" aria-label="سبد خرید">
                <x-icon name="shopping-cart" class="h-6 w-6" />
                @if ($cartCount > 0)
                    <span class="absolute -top-0.5 -end-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-600 px-1 text-[11px] font-bold text-white">{{ fa_num($cartCount) }}</span>
                @endif
            </a>

            @auth
                <div class="relative" x-data="{ open: false }">
                    <button type="button" class="icon-btn relative" @click="open = !open" aria-label="اعلان‌ها">
                        <x-icon name="bell" class="h-6 w-6" />
                        @if ($unread > 0)
                            <span class="absolute -top-0.5 -end-0.5 h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                        @endif
                    </button>
                    <div x-cloak x-show="open" @click.outside="open = false" x-transition class="absolute end-0 mt-2 w-80 rounded-2xl bg-white p-2 shadow-lift ring-1 ring-sand-200">
                        <div class="flex items-center justify-between px-3 py-2">
                            <span class="text-sm font-bold">اعلان‌ها</span>
                            @if ($unread > 0)
                                <form method="post" action="{{ route('notifications.readAll') }}">
                                    @csrf
                                    <button class="text-xs font-medium text-brand-700">خواندن همه</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            @forelse ($user->notifications()->latest()->take(6)->get() as $n)
                                <a href="{{ route('notifications.read', $n->id) }}" class="flex gap-3 rounded-xl px-3 py-2.5 hover:bg-sand-50 {{ $n->read_at ? '' : 'bg-brand-50/60' }}">
                                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sand-100 text-ink-600"><x-icon name="{{ $n->data['icon'] ?? 'bell' }}" class="h-4 w-4" /></span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold">{{ $n->data['title'] }}</span>
                                        <span class="block truncate text-xs text-ink-500">{{ $n->data['body'] }}</span>
                                    </span>
                                </a>
                            @empty
                                <p class="px-3 py-6 text-center text-sm text-ink-500">اعلان جدیدی ندارید.</p>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="block rounded-xl px-3 py-2 text-center text-xs font-medium text-brand-700 hover:bg-brand-50">همهٔ اعلان‌ها</a>
                    </div>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button type="button" class="flex items-center gap-2 rounded-full p-1 ps-1.5 hover:bg-sand-100" @click="open = !open">
                        <span class="avatar h-9 w-9 text-sm">{{ $user->initials() }}</span>
                        <span class="hidden text-sm font-semibold sm:block">{{ $user->name }}</span>
                        <x-icon name="chevron-down" class="hidden h-4 w-4 text-ink-400 sm:block" />
                    </button>
                    <div x-cloak x-show="open" @click.outside="open = false" x-transition class="absolute end-0 mt-2 w-64 rounded-2xl bg-white p-2 shadow-lift ring-1 ring-sand-200">
                        @if ($user->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-item"><x-icon name="squares-2x2" class="h-5 w-5" /> پنل مدیریت</a>
                        @endif
                        @if ($user->cookProfile)
                            <a href="{{ route('cook.pending') }}" class="nav-item"><x-icon name="fire" class="h-5 w-5" /> پنل آشپز</a>
                        @else
                            <a href="{{ route('become-cook') }}" class="nav-item"><x-icon name="fire" class="h-5 w-5" /> آشپز شوید</a>
                        @endif
                        @if ($user->courierProfile)
                            <a href="{{ route('courier.pending') }}" class="nav-item"><x-icon name="truck" class="h-5 w-5" /> پنل پیک</a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="nav-item"><x-icon name="receipt-percent" class="h-5 w-5" /> سفارش‌های من</a>
                        <a href="{{ route('wallet.index') }}" class="nav-item"><x-icon name="wallet" class="h-5 w-5" /> کیف پول و امتیاز</a>
                        <a href="{{ route('addresses.index') }}" class="nav-item"><x-icon name="map-pin" class="h-5 w-5" /> آدرس‌ها</a>
                        <a href="{{ route('favorites.index') }}" class="nav-item"><x-icon name="heart" class="h-5 w-5" /> علاقه‌مندی‌ها</a>
                        <a href="{{ route('profile.edit') }}" class="nav-item"><x-icon name="user-circle" class="h-5 w-5" /> حساب کاربری</a>
                        <a href="{{ route('tickets.create') }}" class="nav-item"><x-icon name="lifebuoy" class="h-5 w-5" /> پشتیبانی</a>
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-item w-full text-rose-600"><x-icon name="arrow-right-on-rectangle" class="h-5 w-5" /> خروج</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary btn-sm hidden sm:inline-flex">ورود</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">ثبت‌نام</a>
            @endauth

            <button type="button" class="icon-btn md:hidden" @click="mobileMenu = !mobileMenu" aria-label="منو">
                <x-icon name="list-bullet" class="h-6 w-6" />
            </button>
        </div>
    </div>

    <div x-cloak x-show="mobileMenu" class="border-t border-sand-200 bg-white px-4 py-3 md:hidden">
        <form action="{{ route('explore') }}" method="get" class="relative mb-3">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="جستجوی غذا یا آشپزخانه…" class="input ps-10" />
        </form>
        <a href="{{ route('home') }}" class="nav-item">خانه</a>
        <a href="{{ route('explore') }}" class="nav-item">غذاهای امروز</a>
        <a href="{{ route('posts.index') }}" class="nav-item">دستور پخت</a>
        @guest
            <a href="{{ route('login') }}" class="nav-item">ورود</a>
        @endguest
    </div>
</header>

{{-- Mobile bottom navigation (app-like) --}}
@php
    $signedIn = auth()->check();
    $links = [
        ['home', route('home'), 'home', 'خانه'],
        ['explore', route('explore'), 'magnifying-glass', 'جستجو'],
        ['cart.index', route('cart.index'), 'shopping-cart', 'سبد'],
        $signedIn ? ['orders.index', route('orders.index'), 'receipt-percent', 'سفارش‌ها'] : ['posts.index', route('posts.index'), 'document-text', 'دستور پخت'],
        $signedIn ? ['profile', route('profile.edit'), 'user-circle', 'پروفایل'] : ['login', route('login'), 'arrow-right-on-rectangle', 'ورود'],
    ];
@endphp
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-sand-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden">
    <div class="grid grid-cols-5">
        @foreach ($links as [$route, $url, $icon, $label])
            <a href="{{ $url }}" class="flex flex-col items-center gap-0.5 py-2 text-[11px] font-medium {{ request()->routeIs($route) ? 'text-brand-700' : 'text-ink-500' }}">
                <span class="relative">
                    <x-icon name="{{ $icon }}" class="h-6 w-6" />
                    @if ($route === 'cart.index' && $cartCount > 0)
                        <span class="absolute -top-1 -end-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-600 px-1 text-[10px] font-bold text-white">{{ fa_num($cartCount) }}</span>
                    @endif
                </span>
                {{ $label }}
            </a>
        @endforeach
    </div>
</nav>

<footer class="mt-16 border-t border-sand-200 bg-white pb-24 md:pb-0">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-4">
        <div class="md:col-span-2">
            <div class="flex items-center gap-2">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-600 text-white"><x-icon name="soup" class="h-6 w-6" /></span>
                <span class="text-lg font-extrabold">{{ config('nooshjan.name') }}</span>
            </div>
            <p class="mt-4 max-w-md text-sm leading-7 text-ink-600">{{ config('nooshjan.tagline') }}؛ سفارش غذای سالم و خانگی از آشپزهای محلهٔ خودتان، با تحویل حضوری یا پیک.</p>
            <div class="mt-4 flex flex-wrap gap-4 text-sm text-ink-600">
                <span class="inline-flex items-center gap-1.5"><x-icon name="phone" class="h-4 w-4" /> {{ setting('support_phone') }}</span>
                <span class="inline-flex items-center gap-1.5"><x-icon name="envelope" class="h-4 w-4" /> {{ setting('support_email') }}</span>
            </div>
        </div>
        <div>
            <h4 class="text-sm font-bold">دسترسی سریع</h4>
            <ul class="mt-4 space-y-2 text-sm text-ink-600">
                <li><a class="hover:text-brand-700" href="{{ route('explore') }}">غذاهای امروز</a></li>
                <li><a class="hover:text-brand-700" href="{{ route('posts.index') }}">دستور پخت و مقاله‌ها</a></li>
                <li><a class="hover:text-brand-700" href="{{ route('become-cook') }}">آشپز شوید</a></li>
                <li><a class="hover:text-brand-700" href="{{ route('become-courier') }}">پیک شوید</a></li>
                <li><a class="hover:text-brand-700" href="{{ route('tickets.create') }}">پشتیبانی</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-sm font-bold">نوش‌جان</h4>
            <ul class="mt-4 space-y-2 text-sm text-ink-600">
                <li><a class="hover:text-brand-700" href="{{ route('pages.show', 'about') }}">دربارهٔ ما</a></li>
                <li><a class="hover:text-brand-700" href="{{ route('pages.show', 'terms') }}">قوانین و مقررات</a></li>
                <li><a class="hover:text-brand-700" href="{{ route('pages.show', 'privacy') }}">حریم خصوصی</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-sand-200 py-4 text-center text-xs text-ink-500">
        © {{ fa_digits(\App\Support\Jalali::fromDateTime(now())['jy']) }} نوش‌جان — ساخته‌شده با Laravel
    </div>
</footer>

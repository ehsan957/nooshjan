@extends('layouts.app')
@section('title', 'حساب کاربری – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="حساب کاربری" />

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card space-y-4 p-5">
                    @csrf
                    @method('put')
                    <h2 class="font-bold">اطلاعات شخصی</h2>
                    <div class="flex items-center gap-4">
                        <img src="{{ $user->avatarUrl() }}" alt="" class="h-20 w-20 rounded-full object-cover ring-2 ring-sand-200" x-ref="avatar" />
                        <label class="btn btn-secondary btn-sm cursor-pointer">
                            <x-icon name="camera" class="h-4 w-4" /> تغییر عکس
                            <input type="file" name="avatar" accept="image/*" class="sr-only" onchange="const f = this.files[0]; if (f) { $refs.avatar.src = URL.createObjectURL(f); }" x-ref="file" />
                        </label>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="name">نام و نام خانوادگی</label>
                            <input id="name" type="text" name="name" class="input" value="{{ old('name', $user->name) }}" required />
                            <x-ui.error for="name" />
                        </div>
                        <div>
                            <label class="label" for="mobile">شمارهٔ موبایل</label>
                            <input id="mobile" type="tel" :value="{{ $user->mobile }}" dir="ltr" class="input text-end" disabled />
                            <p class="hint">برای تغییر شماره با پشتیبانی تماس بگیرید.</p>
                        </div>
                        <div>
                            <label class="label" for="email">ایمیل (اختیاری)</label>
                            <input id="email" type="email" name="email" class="input" value="{{ old('email', $user->email) }}" />
                            <x-ui.error for="email" />
                        </div>
                        <div>
                            <label class="label" for="city_id">شهر</label>
                            <select id="city_id" name="city_id" class="input">
                                <option value="">—</option>
                                @foreach (\App\Models\City::query()->active()->get() as $city)
                                    <option value="{{ $city->id }}" @selected(old('city_id', $user->city_id) == $city->id)>{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h2 class="mt-4 border-t border-sand-100 pt-4 font-bold">تغییر رمز عبور</h2>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="label" for="current_password">رمز فعلی</label>
                            <input id="current_password" type="password" name="current_password" class="input" />
                            <x-ui.error for="current_password" />
                        </div>
                        <div>
                            <label class="label" for="password">رمز جدید</label>
                            <input id="password" type="password" name="password" class="input" />
                            <x-ui.error for="password" />
                        </div>
                        <div>
                            <label class="label" for="password_confirmation">تکرار رمز جدید</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="input" />
                        </div>
                    </div>

                    <h2 class="mt-4 border-t border-sand-100 pt-4 font-bold">تنظیمات اعلان</h2>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ([['order_updates', 'وضعیت سفارش'], ['promotions', 'غذای جدید آشپزخانه‌ها و تخفیف‌ها'], ['reviews', 'پاسخ و نظر جدید']] as [$key, $label])
                            <label class="flex items-center gap-2 rounded-xl bg-sand-50 p-3 text-sm">
                                <input type="checkbox" name="notification_prefs[]" value="{{ $key }}" class="rounded border-sand-300 text-brand-600" @checked($user->notificationPref($key)) />
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-primary">ذخیرهٔ تغییرات</button>
                </form>

                <div class="grid gap-4 sm:grid-cols-2">
                    @unless ($user->cookProfile)
                        <a href="{{ route('become-cook') }}" class="card flex items-center gap-3 p-4 transition hover:shadow-lift">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700"><x-icon name="fire" class="h-6 w-6" /></span>
                            <div><p class="font-bold">آشپزخانهٔ شما در نوش‌جان</p><p class="text-xs text-ink-500">غذای خانگی بگذارید و درآمد داشته باشید</p></div>
                        </a>
                    @endunless
                    @unless ($user->courierProfile)
                        <a href="{{ route('become-courier') }}" class="card flex items-center gap-3 p-4 transition hover:shadow-lift">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-700"><x-icon name="truck" class="h-6 w-6" /></span>
                            <div><p class="font-bold">پیک نوش‌جان شوید</p><p class="text-xs text-ink-500">در زمان آزادتان مأموریت بپذیرید</p></div>
                        </a>
                    @endunless
                </div>
            </div>

            <aside class="space-y-4">
                <div class="card p-5 text-center">
                    <span class="avatar mx-auto h-20 w-20 text-3xl">{{ $user->initials() }}</span>
                    <p class="mt-3 font-bold">{{ $user->name }}</p>
                    <p class="text-xs text-ink-500" dir="ltr">{{ fa_digits($user->mobile) }}</p>
                    <div class="mt-4 grid grid-cols-2 gap-2 text-center">
                        <div class="rounded-xl bg-sand-50 p-3"><p class="text-lg font-extrabold">{{ fa_num($user->orders()->count()) }}</p><p class="text-xs text-ink-500">سفارش</p></div>
                        <div class="rounded-xl bg-sand-50 p-3"><p class="text-lg font-extrabold">{{ fa_num($user->loyalty_points) }}</p><p class="text-xs text-ink-500">امتیاز</p></div>
                    </div>
                    <a href="{{ route('wallet.index') }}" class="btn btn-secondary btn-block mt-4"><x-icon name="wallet" class="h-5 w-5" /> کیف پول: {{ fa_price($user->wallet_balance) }}</a>
                </div>
                @if ($user->roles->contains('code', 'customer') && ! $user->cookProfile && ! $user->courierProfile && ! $user->isAdmin())
                    <div class="rounded-2xl bg-brand-50 p-4 text-sm leading-6 text-brand-900">
                        <p class="font-bold">عضویت: مشتری</p>
                        <p class="text-xs text-brand-800/80">برای فروش غذا یا پیک شدن، درخواست خود را ثبت کنید؛ مدیر پس از بررسی آن را تأیید می‌کند.</p>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection

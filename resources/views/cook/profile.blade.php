@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header title="تنظیمات آشپزخانه" subtitle="اطلاعات، روش‌های تحویل و پرداخت و شرایط ارسال را تعیین کنید." />

    <form method="post" action="{{ route('cook.profile.update') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @method('put')
        <div class="space-y-6 xl:col-span-2">
            <div class="card space-y-4 p-5">
                <h2 class="font-bold">اطلاعات آشپزخانه</h2>
                <div class="flex flex-wrap gap-4">
                    <div class="text-center">
                        <img src="{{ $cook->logoUrl() }}" alt="" class="h-24 w-24 rounded-3xl object-cover" />
                        <label class="btn btn-secondary btn-sm mt-2 cursor-pointer">تغییر لوگو<input type="file" name="logo" accept="image/*" class="sr-only" /></label>
                        @if ($cook->logo)<label class="mt-1 flex items-center justify-center gap-1 text-xs text-rose-600"><input type="checkbox" name="remove_logo" value="1" /> حذف</label>@endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <img src="{{ $cook->coverUrl() }}" alt="" class="h-28 w-full rounded-2xl object-cover" />
                        <div class="mt-2 flex items-center gap-3">
                            <label class="btn btn-secondary btn-sm cursor-pointer">تغییر تصویر جلد<input type="file" name="cover_image" accept="image/*" class="sr-only" /></label>
                            @if ($cook->cover_image)<label class="flex items-center gap-1 text-xs text-rose-600"><input type="checkbox" name="remove_cover" value="1" /> حذف</label>@endif
                        </div>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="label" for="kitchen_name">نام آشپزخانه</label><input id="kitchen_name" type="text" name="kitchen_name" class="input" value="{{ old('kitchen_name', $cook->kitchen_name) }}" required /><x-ui.error for="kitchen_name" /></div>
                    <div><label class="label" for="city_id">شهر</label><select id="city_id" name="city_id" class="input" required>@foreach ($cities as $city)<option value="{{ $city->id }}" @selected(old('city_id', $cook->city_id) == $city->id)>{{ $city->name }}</option>@endforeach</select></div>
                </div>
                <div><label class="label" for="address">نشانی (برای تحویل حضوری و پیک)</label><textarea id="address" name="address" rows="2" class="input" required>{{ old('address', $cook->address) }}</textarea><x-ui.error for="address" /></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="label" for="lat">عرض جغرافیایی (اختیاری، برای محاسبهٔ فاصله)</label><input id="lat" type="text" name="lat" dir="ltr" class="input text-end" value="{{ old('lat', $cook->lat) }}" /></div>
                    <div><label class="label" for="lng">طول جغرافیایی</label><input id="lng" type="text" name="lng" dir="ltr" class="input text-end" value="{{ old('lng', $cook->lng) }}" /></div>
                </div>
                <div><label class="label" for="bio">معرفی</label><textarea id="bio" name="bio" rows="4" class="input">{{ old('bio', $cook->bio) }}</textarea></div>
                <div><label class="label" for="specialties">تخصص‌ها</label><input id="specialties" type="text" name="specialties" class="input" value="{{ old('specialties', $cook->specialties) }}" /></div>
            </div>

            <div class="card space-y-4 p-5">
                <h2 class="font-bold">تحویل و پرداخت</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <span class="label">روش‌های تحویل مجاز</span>
                        @if (empty($enabledModes))<p class="text-xs text-rose-600">مدیر فعلاً همهٔ روش‌های تحویل را غیرفعال کرده است.</p>@endif
                        <div class="space-y-2">
                            @foreach ($enabledModes as $mode)
                                <label class="flex items-center gap-2 rounded-xl border border-sand-200 p-3 text-sm has-checked:border-brand-600 has-checked:bg-brand-50">
                                    <input type="checkbox" name="delivery_modes[]" value="{{ $mode }}" class="rounded border-sand-300 text-brand-600" @checked(in_array($mode, old('delivery_modes', $cook->delivery_modes ?? []))) />
                                    <x-icon name="{{ config('nooshjan.delivery_modes.'.$mode.'.icon') }}" class="h-5 w-5 text-brand-600" /> {{ config("nooshjan.delivery_modes.$mode.label") }}
                                </label>
                            @endforeach
                        </div>
                        <x-ui.error for="delivery_modes" />
                    </div>
                    <div>
                        <span class="label">روش‌های پرداخت مجاز</span>
                        <p class="hint mb-2">فقط روش‌هایی که مدیر سامانه فعال کرده باشد قابل انتخاب است.</p>
                        <div class="space-y-2">
                            @foreach ($enabledPayments as $method)
                                <label class="flex items-center gap-2 rounded-xl border border-sand-200 p-3 text-sm has-checked:border-brand-600 has-checked:bg-brand-50">
                                    <input type="checkbox" name="payment_methods[]" value="{{ $method }}" class="rounded border-sand-300 text-brand-600" @checked(in_array($method, old('payment_methods', $cook->payment_methods ?? []))) />
                                    <x-icon name="{{ config('nooshjan.payment_methods.'.$method.'.icon') }}" class="h-5 w-5 text-brand-600" /> {{ config("nooshjan.payment_methods.$method.label") }}
                                </label>
                            @endforeach
                        </div>
                        <x-ui.error for="payment_methods" />
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="label" for="delivery_fee">هزینهٔ ارسال (تومان)</label><input id="delivery_fee" type="number" name="delivery_fee" min="0" step="1000" class="input" value="{{ old('delivery_fee', $cook->delivery_fee) }}" /><p class="hint">صفر = تعرفهٔ پیش‌فرض سامانه ({{ fa_price(setting('delivery_base_fee')) }} + {{ fa_price(setting('delivery_per_km_fee')) }} هر کیلومتر)</p></div>
                    <div><label class="label" for="free_delivery_min">ارسال رایگان از (تومان، اختیاری)</label><input id="free_delivery_min" type="number" name="free_delivery_min" min="0" step="1000" class="input" value="{{ old('free_delivery_min', $cook->free_delivery_min) }}" /></div>
                    <div><label class="label" for="delivery_radius_km">شعاع ارسال (کیلومتر)</label><input id="delivery_radius_km" type="number" name="delivery_radius_km" min="0.5" step="0.5" class="input" value="{{ old('delivery_radius_km', $cook->delivery_radius_km) }}" /></div>
                    <div><label class="label" for="min_order">حداقل مبلغ سفارش (تومان)</label><input id="min_order" type="number" name="min_order" min="0" step="1000" class="input" value="{{ old('min_order', $cook->min_order) }}" /></div>
                    <div><label class="label" for="preparation_minutes">زمان آماده‌سازی (دقیقه)</label><input id="preparation_minutes" type="number" name="preparation_minutes" min="5" class="input" value="{{ old('preparation_minutes', $cook->preparation_minutes) }}" /></div>
                </div>
                <div class="space-y-2 rounded-2xl bg-sand-50 p-4">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="auto_accept" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('auto_accept', $cook->auto_accept)) /> تأیید خودکار سفارش‌ها (پس از پرداخت)</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_open" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('is_open', $cook->is_open)) /> آشپزخانه فعال است و سفارش می‌گیرد</label>
                </div>
            </div>

            <div class="card space-y-4 p-5">
                <h2 class="font-bold">اطلاعات مالی و هویتی</h2>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="label" for="national_id">کد ملی</label><input id="national_id" type="text" name="national_id" dir="ltr" class="input text-end" maxlength="10" value="{{ old('national_id', $cook->national_id) }}" required /><x-ui.error for="national_id" /></div>
                    <div><label class="label" for="sheba">شمارهٔ شبا</label><input id="sheba" type="text" name="sheba" dir="ltr" class="input text-end" value="{{ old('sheba', $cook->sheba) }}" /><x-ui.error for="sheba" /></div>
                    <div><label class="label" for="card_number">شمارهٔ کارت (اختیاری)</label><input id="card_number" type="text" name="card_number" dir="ltr" class="input text-end" maxlength="16" value="{{ old('card_number', $cook->card_number) }}" /></div>
                </div>
                <p class="hint">کارمزد شما: <strong>{{ fa_num($cook->commissionRate()) }}٪</strong> از هر سفارش (توسط مدیر تعیین می‌شود).</p>
            </div>
        </div>

        <div class="space-y-4">
            <div class="card p-5 text-center">
                <span class="badge {{ $cook->is_open ? 'bg-herb-50 text-herb-700 ring-herb-200' : 'bg-sand-100 text-ink-600 ring-sand-200' }}">{{ $cook->is_open ? 'سفارش‌گیری فعال' : 'بسته' }}</span>
                <p class="mt-2 text-2xl font-black">{{ fa_digits(number_format($cook->rating_avg, 1)) }}</p>
                <p class="text-xs text-ink-500">امتیاز آشپزخانه از {{ fa_num($cook->rating_count) }} نظر</p>
            </div>
            @foreach ($errors->all() as $error)<p class="error-text">{{ $error }}</p>@endforeach
            <button type="submit" class="btn btn-primary btn-lg btn-block">ذخیرهٔ تنظیمات</button>
        </div>
    </form>
@endsection

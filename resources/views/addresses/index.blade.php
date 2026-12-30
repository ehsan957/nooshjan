@extends('layouts.app')
@section('title', 'آدرس‌ها – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="آدرس‌های من" subtitle="برای ارسال با پیک، آدرس دقیق و موقعیت مکانی را ثبت کنید." />

        <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
            <div class="card p-5 lg:order-2">
                <h3 class="font-bold">{{ $editing ? 'ویرایش آدرس' : 'آدرس جدید' }}</h3>
                <form method="post" action="{{ $editing ? route('addresses.update', $editing) : route('addresses.store') }}" class="mt-4 space-y-3" x-data="geolocate">
                    @csrf
                    @if ($editing)@method('put') @endif
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="label" for="label">عنوان (اختیاری)</label>
                            <input id="label" type="text" name="label" class="input" value="{{ old('label', $editing?->label) }}" placeholder="خانه، محل کار…" />
                        </div>
                        <div>
                            <label class="label" for="city_id">شهر</label>
                            <select id="city_id" name="city_id" class="input" required>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}" @selected(old('city_id', $editing?->city_id) == $city->id)>{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="label" for="recipient_name">نام تحویل‌گیرنده</label>
                            <input id="recipient_name" type="text" name="recipient_name" class="input" value="{{ old('recipient_name', $editing?->recipient_name ?? auth()->user()->name) }}" required />
                        </div>
                        <div>
                            <label class="label" for="recipient_mobile">موبایل تحویل‌گیرنده</label>
                            <input id="recipient_mobile" type="tel" name="recipient_mobile" dir="ltr" class="input text-end" value="{{ old('recipient_mobile', $editing?->recipient_mobile ?? auth()->user()->mobile) }}" required />
                        </div>
                    </div>
                    <div>
                        <label class="label" for="address">نشانی کامل</label>
                        <textarea id="address" name="address" rows="2" class="input" required placeholder="محله، خیابان، پلاک، واحد…">{{ old('address', $editing?->address) }}</textarea>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="label" for="postal_code">کد پستی</label>
                            <input id="postal_code" type="text" name="postal_code" dir="ltr" class="input text-end" maxlength="10" value="{{ old('postal_code', $editing?->postal_code) }}" />
                        </div>
                        <div>
                            <label class="label" for="lat">عرض جغرافیایی</label>
                            <input id="lat" type="text" name="lat" data-lat dir="ltr" class="input text-end" value="{{ old('lat', $editing?->lat) }}" />
                        </div>
                        <div>
                            <label class="label" for="lng">طول جغرافیایی</label>
                            <input id="lng" type="text" name="lng" data-lng dir="ltr" class="input text-end" value="{{ old('lng', $editing?->lng) }}" />
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" class="btn btn-secondary btn-sm" @click="locate()" :disabled="busy"><x-icon name="map-pin" class="h-4 w-4" /> {{ busy ? 'در حال دریافت موقعیت…' : 'استفاده از موقعیت فعلی من' }}</button>
                        <span class="text-xs text-rose-600" x-text="error"></span>
                    </div>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_default" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('is_default') || $editing?->is_default) /> آدرس پیش‌فرض</label>
                    <div class="flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1">{{ $editing ? 'ذخیرهٔ تغییرات' : 'افزودن آدرس' }}</button>
                        @if ($editing)<a href="{{ route('addresses.index') }}" class="btn btn-ghost">انصراف</a>@endif
                    </div>
                    @foreach ($errors->all() as $error)<p class="error-text">{{ $error }}</p>@endforeach
                </form>
            </div>

            <div class="space-y-3 lg:order-1">
                @forelse ($addresses as $address)
                    <div class="card flex flex-wrap items-center gap-4 p-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="{{ $address->label === 'محل کار' ? 'building-office-2' : 'home' }}" class="h-5 w-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold">{{ $address->label ?: 'آدرس' }} @if ($address->is_default)<span class="badge bg-brand-100 text-brand-800">پیش‌فرض</span>@endif</p>
                            <p class="text-sm text-ink-600">{{ $address->full() }}</p>
                            <p class="text-xs text-ink-500">{{ $address->recipient_name }} · {{ fa_digits($address->recipient_mobile) }}@if ($address->lat) · موقعیت ثبت‌شده@endif</p>
                        </div>
                        <div class="flex gap-1">
                            @unless ($address->is_default)
                                <form method="post" action="{{ route('addresses.default', $address) }}">@csrf<button class="btn btn-ghost btn-sm">پیش‌فرض</button></form>
                            @endunless
                            <a href="{{ route('addresses.index', ['edit' => $address->id]) }}" class="btn btn-secondary btn-sm">ویرایش</a>
                            <form method="post" action="{{ route('addresses.destroy', $address) }}" data-confirm="این آدرس حذف شود؟">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form>
                        </div>
                    </div>
                @empty
                    <x-ui.empty icon="map-pin" title="هنوز آدرسی ندارید" text="با افزودن آدرس، ارسال با پیک ممکن می‌شود و هزینهٔ ارسال بر اساس فاصله محاسبه می‌شود." />
                @endforelse
            </div>
        </div>
    </div>
@endsection

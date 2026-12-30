@extends('layouts.app')
@section('title', 'آشپز شوید – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="آشپزخانهٔ خود را در نوش‌جان باز کنید" subtitle="چند پرس اضافه پختید؟ آن را بگذارید؛ همسایه‌ها سفارش می‌دهند و شما درآمد دارید." />

        <div class="grid gap-6 md:grid-cols-[1fr_260px]">
            <form method="post" action="{{ route('become-cook.store') }}" enctype="multipart/form-data" class="card space-y-4 p-5">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="kitchen_name">نام آشپزخانه</label>
                        <input id="kitchen_name" type="text" name="kitchen_name" class="input" value="{{ old('kitchen_name') }}" required placeholder="مثلاً آشپزخانهٔ مریم" />
                        <x-ui.error for="kitchen_name" />
                    </div>
                    <div>
                        <label class="label" for="city_id">شهر</label>
                        <select id="city_id" name="city_id" class="input" required>
                            @foreach ($cities as $city)<option value="{{ $city->id }}" @selected(old('city_id') == $city->id)>{{ $city->name }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="label" for="bio">معرفی آشپزخانه</label>
                    <textarea id="bio" name="bio" rows="4" class="input" required placeholder="چه غذاهایی می‌پزید، تجربه‌تان، منبع مواد اولیه…">{{ old('bio') }}</textarea>
                    <x-ui.error for="bio" />
                </div>
                <div>
                    <label class="label" for="specialties">تخصص‌ها (با ویرگول جدا کنید)</label>
                    <input id="specialties" type="text" name="specialties" class="input" value="{{ old('specialties') }}" placeholder="خورشت‌های سنتی، آش، شیرینی خانگی" />
                </div>
                <div>
                    <label class="label" for="address">نشانی آشپزخانه برای تحویل حضوری</label>
                    <textarea id="address" name="address" rows="2" class="input" required>{{ old('address') }}</textarea>
                    <x-ui.error for="address" />
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label" for="national_id">کد ملی</label>
                        <input id="national_id" type="text" name="national_id" dir="ltr" class="input text-end" maxlength="10" required />
                        <x-ui.error for="national_id" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="sheba">شمارهٔ شبا برای تسویه</label>
                        <input id="sheba" type="text" name="sheba" dir="ltr" class="input text-end" placeholder="IR000000000000000000000000" required />
                        <x-ui.error for="sheba" />
                    </div>
                </div>
                <div>
                    <label class="label" for="logo">عکس آشپزخانه (لوگو یا غذا)</label>
                    <input id="logo" type="file" name="logo" accept="image/*" class="block w-full text-sm file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100" />
                </div>
                <div class="rounded-2xl bg-sand-50 p-4 text-sm leading-6 text-ink-600">
                    <p class="font-bold text-ink-800">بعد از تأیید چه می‌شود؟</p>
                    <ul class="mt-1 list-disc space-y-1 ps-5">
                        <li>غذاها را با عکس و توضیح ثبت می‌کنید (پس از تأیید مدیر منتشر می‌شود).</li>
                        <li>هر روز تعداد پرس و بازهٔ آماده‌شدن را تعیین می‌کنید.</li>
                        <li>روش تحویل (حضوری/پیک) و روش‌های پرداخت را خودتان انتخاب می‌کنید.</li>
                        <li>درآمدتان در پنل «تسویهٔ حساب» دیده می‌شود و به‌صورت هفتگی تسویه می‌گردد.</li>
                    </ul>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">ثبت درخواست</button>
            </form>

            <aside class="space-y-4">
                <div class="card p-5">
                    <h3 class="font-bold">مزای‌ها</h3>
                    <ul class="mt-3 space-y-3 text-sm text-ink-700">
                        <li class="flex gap-2"><x-icon name="banknotes" class="h-5 w-5 text-herb-600" /> درآمد مستقیم از هر پرس</li>
                        <li class="flex gap-2"><x-icon name="clock" class="h-5 w-5 text-brand-600" /> برنامه‌ریزی روزانه یا هفتگی</li>
                        <li class="flex gap-2"><x-icon name="star" class="h-5 w-5 text-gold-500" /> ساخت برند با نظر مشتریان</li>
                        <li class="flex gap-2"><x-icon name="truck" class="h-5 w-5 text-sky-600" /> شبکهٔ پیک نوش‌جان</li>
                    </ul>
                </div>
                <div class="card p-5 text-sm">
                    <p class="font-bold">کارمزد سامانه</p>
                    <p class="mt-1 text-2xl font-black text-brand-700">{{ fa_num(setting('commission_rate')) }}٪</p>
                    <p class="text-xs text-ink-500">از هر سفارش؛ بقیهٔ مبلغ به شما تعلق دارد.</p>
                </div>
            </aside>
        </div>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'پیک شوید – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="پیک نوش‌جان شوید" subtitle="در زمان آزاد خود مأموریت‌های تحویل غذا را بپذیرید." />
        <form method="post" action="{{ route('become-courier.store') }}" class="card space-y-4 p-6">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="vehicle_type">وسیلهٔ نقلیه</label>
                    <select id="vehicle_type" name="vehicle_type" class="input" required>
                        @foreach (config('nooshjan.vehicle_types') as $value => $label)<option value="{{ $value }}" @selected(old('vehicle_type') == $value)>{{ $label }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="plate_number">شمارهٔ پلاک (اختیاری)</label>
                    <input id="plate_number" type="text" name="plate_number" class="input" value="{{ old('plate_number') }}" />
                </div>
                <div>
                    <label class="label" for="national_id">کد ملی</label>
                    <input id="national_id" type="text" name="national_id" dir="ltr" class="input text-end" maxlength="10" required />
                    <x-ui.error for="national_id" />
                </div>
                <div>
                    <label class="label" for="city_id">شهر فعالیت</label>
                    <select id="city_id" name="city_id" class="input" required>
                        @foreach ($cities as $city)<option value="{{ $city->id }}" @selected(old('city_id') == $city->id)>{{ $city->name }}</option>@endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="sheba">شمارهٔ شبا (اختیاری)</label>
                    <input id="sheba" type="text" name="sheba" dir="ltr" class="input text-end" placeholder="IR000000000000000000000000" />
                </div>
            </div>
            <div class="rounded-2xl bg-sky-50 p-4 text-sm leading-6 text-sky-900">
                هزینهٔ ارسال هر سفارش به پیک تعلق دارد. پس از تأیید مدیر، پنل پیک برایتان فعال می‌شود و می‌توانید وضعیت «حاضر به کار» را روشن کنید.
            </div>
            <button type="submit" class="btn btn-primary btn-lg">ثبت درخواست</button>
        </form>
    </div>
@endsection

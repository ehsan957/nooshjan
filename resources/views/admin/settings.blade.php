@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="تنظیمات سامانه" subtitle="این مقادیر بر همهٔ آشپزخانه‌ها و سفارش‌ها اعمال می‌شود." />

    <form method="post" action="{{ route('admin.settings.update') }}" class="grid gap-6 xl:grid-cols-2">
        @csrf
        @method('put')
        @php($s = $settings)
        <div class="space-y-6">
            <div class="card space-y-4 p-5">
                <h2 class="font-bold">مالی</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="label" for="commission_rate">کارمزد سامانه (٪)</label><input id="commission_rate" type="number" name="commission_rate" step="0.5" min="0" max="60" class="input" value="{{ old('commission_rate', $s['commission_rate']) }}" required /><p class="hint">هر آشپزخانه می‌تواند کارمزد اختصاصی داشته باشد.</p><x-ui.error for="commission_rate" /></div>
                    <div><label class="label" for="min_order_amount">حداقل مبلغ سفارش (تومان)</label><input id="min_order_amount" type="number" name="min_order_amount" min="0" step="1000" class="input" value="{{ old('min_order_amount', $s['min_order_amount']) }}" /></div>
                    <div><label class="label" for="loyalty_point_per_toman">هر امتیاز وفاداری به‌ازای (تومان خرید)</label><input id="loyalty_point_per_toman" type="number" name="loyalty_point_per_toman" min="0" step="1000" class="input" value="{{ old('loyalty_point_per_toman', $s['loyalty_point_per_toman']) }}" /></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="label" for="points_credit_step">گام تبدیل (امتیاز)</label><input id="points_credit_step" type="number" name="points_credit_step" min="1" class="input" value="{{ old('points_credit_step', $s['points_credit_step']) }}" /></div>
                        <div><label class="label" for="points_credit_value">اعتبار هر گام (تومان)</label><input id="points_credit_value" type="number" name="points_credit_value" min="0" step="1000" class="input" value="{{ old('points_credit_value', $s['points_credit_value']) }}" /></div>
                    </div>
                </div>
            </div>

            <div class="card space-y-4 p-5">
                <h2 class="font-bold">روش‌های پرداخت مجاز در سامانه</h2>
                <p class="hint">اگر روشی را غیرفعال کنید، هیچ آشپزخانه‌ای نمی‌تواند آن را بپذیرد و در صفحهٔ تسویه نمایش داده نمی‌شود.</p>
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach (config('nooshjan.payment_methods') as $value => $meta)
                        <label class="flex items-start gap-3 rounded-xl border-2 border-sand-200 p-3 has-checked:border-brand-600 has-checked:bg-brand-50/50">
                            <input type="checkbox" name="payment_methods[]" value="{{ $value }}" class="mt-1 rounded border-sand-300 text-brand-600" @checked(in_array($value, old('payment_methods', $s['payment_methods']))) />
                            <span><span class="flex items-center gap-1.5 text-sm font-bold"><x-icon name="{{ $meta['icon'] }}" class="h-5 w-5 text-brand-600" /> {{ $meta['short'] }}</span><span class="block text-xs text-ink-500">{{ $meta['label'] }}</span></span>
                        </label>
                    @endforeach
                </div>
                <x-ui.error for="payment_methods" />
                <x-ui.error for="payment_methods.0" />
            </div>

            <div class="card space-y-4 p-5">
                <h2 class="font-bold">تحویل و ارسال</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach (config('nooshjan.delivery_modes') as $value => $meta)
                        <label class="flex items-center gap-3 rounded-xl border-2 border-sand-200 p-3 has-checked:border-brand-600 has-checked:bg-brand-50/50">
                            <input type="checkbox" name="delivery_modes[]" value="{{ $value }}" class="rounded border-sand-300 text-brand-600" @checked(in_array($value, old('delivery_modes', $s['delivery_modes']))) />
                            <x-icon name="{{ $meta['icon'] }}" class="h-5 w-5 text-brand-600" /><span class="text-sm font-bold">{{ $meta['label'] }}</span>
                        </label>
                    @endforeach
                </div>
                <x-ui.error for="delivery_modes" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="label" for="delivery_base_fee">هزینهٔ پایهٔ ارسال (تومان)</label><input id="delivery_base_fee" type="number" name="delivery_base_fee" min="0" step="1000" class="input" value="{{ old('delivery_base_fee', $s['delivery_base_fee']) }}" required /></div>
                    <div><label class="label" for="delivery_per_km_fee">هزینهٔ هر کیلومتر (تومان)</label><input id="delivery_per_km_fee" type="number" name="delivery_per_km_fee" min="0" step="500" class="input" value="{{ old('delivery_per_km_fee', $s['delivery_per_km_fee']) }}" required /></div>
                    <div><label class="label" for="free_delivery_min">ارسال رایگان از (تومان، ۰ = غیرفعال)</label><input id="free_delivery_min" type="number" name="free_delivery_min" min="0" step="1000" class="input" value="{{ old('free_delivery_min', $s['free_delivery_min']) }}" /></div>
                    <div><label class="label" for="max_delivery_distance_km">حداکثر شعاع ارسال (کیلومتر)</label><input id="max_delivery_distance_km" type="number" name="max_delivery_distance_km" min="1" step="0.5" class="input" value="{{ old('max_delivery_distance_km', $s['max_delivery_distance_km']) }}" required /></div>
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="auto_assign_courier" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('auto_assign_courier', (bool) $s['auto_assign_courier'])) /> تخصیص خودکار نزدیک‌ترین پیک هنگام آماده‌شدن سفارش</label>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-4 p-5">
                <h2 class="font-bold">سفارش‌ها</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="label" for="order_auto_cancel_minutes">لغو خودکار سفارش بی‌پاسخ (دقیقه)</label><input id="order_auto_cancel_minutes" type="number" name="order_auto_cancel_minutes" min="5" class="input" value="{{ old('order_auto_cancel_minutes', $s['order_auto_cancel_minutes']) }}" required /></div>
                    <div><label class="label" for="auto_complete_hours">تکمیل خودکار پس از تحویل (ساعت)</label><input id="auto_complete_hours" type="number" name="auto_complete_hours" min="1" class="input" value="{{ old('auto_complete_hours', $s['auto_complete_hours']) }}" required /></div>
                    <div><label class="label" for="menu_max_days_ahead">چند روز جلوتر آشپزها بتوانند منو بگذارند</label><input id="menu_max_days_ahead" type="number" name="menu_max_days_ahead" min="1" max="30" class="input" value="{{ old('menu_max_days_ahead', $s['menu_max_days_ahead']) }}" required /></div>
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="review_requires_approval" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('review_requires_approval', (bool) $s['review_requires_approval'])) /> نظرات مشتریان پیش از انتشار تأیید شوند</label>
            </div>

            <div class="card space-y-4 p-5">
                <h2 class="font-bold">پشتیبانی و صفحات</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="label" for="support_phone">تلفن پشتیبانی</label><input id="support_phone" type="text" name="support_phone" class="input" value="{{ old('support_phone', $s['support_phone']) }}" /></div>
                    <div><label class="label" for="support_email">ایمیل پشتیبانی</label><input id="support_email" type="email" name="support_email" class="input" value="{{ old('support_email', $s['support_email']) }}" /></div>
                </div>
                @foreach (['about_text' => 'دربارهٔ ما', 'terms_text' => 'قوانین و مقررات', 'privacy_text' => 'حریم خصوصی'] as $key => $label)
                    <div><label class="label" for="{{ $key }}">{{ $label }}</label><textarea id="{{ $key }}" name="{{ $key }}" rows="4" class="input font-mono text-xs leading-6" placeholder="HTML مجاز است">{{ old($key, $s[$key]) }}</textarea></div>
                @endforeach
            </div>

            @foreach ($errors->all() as $error)<p class="error-text">{{ $error }}</p>@endforeach
            <button type="submit" class="btn btn-primary btn-lg btn-block">ذخیرهٔ تنظیمات</button>
            <div class="card p-5 text-sm">
                <p class="font-bold">راهنمای استقرار</p>
                <ul class="mt-2 list-disc space-y-1 ps-5 text-xs leading-6 text-ink-600">
                    <li>زمان‌بندی خودکار: <code dir="ltr" class="rounded bg-sand-100 px-1">* * * * * php artisan schedule:run</code></li>
                    <li>صف ارسال پیامک: <code dir="ltr" class="rounded bg-sand-100 px-1">php artisan queue:work</code> (با درایور database/redis)</li>
                    <li>درگاه واقعی: <code dir="ltr" class="rounded bg-sand-100 px-1">PAYMENT_DRIVER=zarinpal</code> و کلید merchant را در <code>.env</code> بگذارید.</li>
                </ul>
            </div>
        </div>
    </form>
@endsection

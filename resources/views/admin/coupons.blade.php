@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="کدهای تخفیف" :subtitle="$editing ? 'ویرایش کد ' . $editing->code : 'ساخت کد تخفیف جدید'" >
        @if ($editing)<a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary btn-sm">انصراف از ویرایش</a>@endif
    </x-ui.page-header>
    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        <form method="post" action="{{ $editing ? route('admin.coupons.update', $editing) : route('admin.coupons.store') }}" class="card space-y-3 p-5">
            @csrf @if ($editing)@method('put') @endif
            <div><label class="label" for="code">کد (لاتین)</label><input id="code" type="text" name="code" dir="ltr" class="input text-end uppercase" value="{{ old('code', $editing?->code) }}" required /><x-ui.error for="code" /></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="label" for="type">نوع</label><select id="type" name="type" class="input"><option value="percent" @selected(old('type', $editing?->type) === 'percent')>درصدی</option><option value="fixed" @selected(old('type', $editing?->type) === 'fixed')>مبلغ ثابت</option></select></div>
                <div><label class="label" for="value">مقدار</label><input id="value" type="number" name="value" class="input" value="{{ old('value', $editing?->value) }}" required /><x-ui.error for="value" /></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="label" for="min_order">حداقل سفارش (تومان)</label><input id="min_order" type="number" name="min_order" min="0" class="input" value="{{ old('min_order', $editing?->min_order) }}" /></div>
                <div><label class="label" for="max_discount">حداکثر تخفیف (تومان)</label><input id="max_discount" type="number" name="max_discount" min="0" class="input" value="{{ old('max_discount', $editing?->max_discount) }}" /></div>
                <div><label class="label" for="usage_limit">سقف کل استفاده</label><input id="usage_limit" type="number" name="usage_limit" min="1" class="input" value="{{ old('usage_limit', $editing?->usage_limit) }}" /></div>
                <div><label class="label" for="per_user_limit">سقف به‌ازای هر کاربر</label><input id="per_user_limit" type="number" name="per_user_limit" min="1" class="input" value="{{ old('per_user_limit', $editing?->per_user_limit ?? 1) }}" required /></div>
                <div><label class="label" for="starts_at">شروع</label><input id="starts_at" type="datetime-local" name="starts_at" class="input" value="{{ old('starts_at', $editing?->starts_at?->format('Y-m-d\TH:i')) }}" /></div>
                <div><label class="label" for="expires_at">انقضا</label><input id="expires_at" type="datetime-local" name="expires_at" class="input" value="{{ old('expires_at', $editing?->expires_at?->format('Y-m-d\TH:i')) }}" /></div>
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="first_order_only" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('first_order_only', $editing?->first_order_only)) /> فقط اولین سفارش مشتری</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('is_active', $editing?->is_active ?? true)) /> فعال</label>
            @foreach ($errors->all() as $error)<p class="error-text">{{ $error }}</p>@endforeach
            <button class="btn btn-primary btn-block">{{ $editing ? 'ذخیرهٔ تغییرات' : 'ساخت کد تخفیف' }}</button>
        </form>

        <div class="card overflow-x-auto">
            <table class="table-base">
                <thead><tr><th>کد</th><th>توضیح</th><th>استفاده</th><th>وضعیت</th><th>اقدام</th></tr></thead>
                <tbody>
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td><span dir="ltr" class="rounded-lg bg-sand-100 px-2 py-1 font-mono text-xs font-bold">{{ $coupon->code }}</span></td>
                            <td class="text-sm">{{ $coupon->description() }}</td>
                            <td class="text-sm">{{ fa_num($coupon->used_count) }}@if ($coupon->usage_limit) / {{ fa_num($coupon->usage_limit) }}@endif</td>
                            <td><x-ui.status :status="$coupon->is_active ? 'active' : 'suspended'" :label="$coupon->is_active ? 'فعال' : 'غیرفعال'" /></td>
                            <td><div class="flex gap-1"><a href="{{ route('admin.coupons.index', ['edit' => $coupon->id]) }}" class="btn btn-secondary btn-sm">ویرایش</a><form method="post" action="{{ route('admin.coupons.destroy', $coupon) }}" data-confirm="کد حذف شود؟">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-5 py-3">{{ $coupons->links() }}</div>
        </div>
    </div>
@endsection

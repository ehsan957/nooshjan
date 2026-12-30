<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\Settings;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['settings' => Settings::all()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:60'],
            'payment_methods' => ['required', 'array', 'min:1'],
            'payment_methods.*' => ['in:cash,wallet,online'],
            'delivery_modes' => ['required', 'array', 'min:1'],
            'delivery_modes.*' => ['in:pickup,courier'],
            'delivery_base_fee' => ['required', 'integer', 'min:0', 'max:500000'],
            'delivery_per_km_fee' => ['required', 'integer', 'min:0', 'max:100000'],
            'free_delivery_min' => ['nullable', 'integer', 'min:0'],
            'max_delivery_distance_km' => ['required', 'numeric', 'min:1', 'max:100'],
            'order_auto_cancel_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'min_order_amount' => ['nullable', 'integer', 'min:0'],
            'menu_max_days_ahead' => ['required', 'integer', 'min:1', 'max:30'],
            'auto_assign_courier' => ['nullable', 'boolean'],
            'loyalty_point_per_toman' => ['required', 'integer', 'min:0'],
            'points_credit_step' => ['required', 'integer', 'min:1'],
            'points_credit_value' => ['required', 'integer', 'min:0'],
            'review_requires_approval' => ['nullable', 'boolean'],
            'auto_complete_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'support_phone' => ['nullable', 'string', 'max:30'],
            'support_email' => ['nullable', 'email', 'max:120'],
            'about_text' => ['nullable', 'string', 'max:100000'],
            'terms_text' => ['nullable', 'string', 'max:100000'],
            'privacy_text' => ['nullable', 'string', 'max:100000'],
        ], [], [
            'commission_rate' => 'درصد کارمزد', 'payment_methods' => 'روش‌های پرداخت', 'delivery_modes' => 'روش‌های تحویل',
            'delivery_base_fee' => 'هزینهٔ پایه ارسال', 'delivery_per_km_fee' => 'هزینهٔ هر کیلومتر',
        ]);

        foreach (['auto_assign_courier', 'review_requires_approval'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }
        foreach (['free_delivery_min', 'min_order_amount'] as $k) {
            $data[$k] = ($data[$k] ?? '') === '' ? 0 : (int) en_digits((string) $data[$k]);
        }
        foreach (['commission_rate', 'delivery_base_fee', 'delivery_per_km_fee', 'max_delivery_distance_km', 'order_auto_cancel_minutes', 'menu_max_days_ahead', 'loyalty_point_per_toman', 'points_credit_step', 'points_credit_value', 'auto_complete_hours'] as $k) {
            $data[$k] = en_digits((string) $data[$k]);
        }

        $old = array_intersect_key(Settings::all(), $data);
        Settings::set($data);
        AuditService::log('settings.updated', null, $old, $data);

        return back()->with('success', 'تنظیمات سامانه ذخیره شد.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\CookProfile;
use App\Models\Coupon;
use App\Services\AuditService;

class CouponController extends Controller
{
    public function index()
    {
        return view('admin.coupons', [
            'coupons' => Coupon::query()->with('cook')->latest('id')->paginate(15),
            'editing' => request('edit') ? Coupon::query()->find(request('edit')) : null,
            'cooks' => CookProfile::query()->approved()->orderBy('kitchen_name')->get(),
        ]);
    }

    public function store(CouponRequest $request)
    {
        $coupon = Coupon::query()->create($this->payload($request));
        AuditService::log('coupon.created', $coupon);

        return redirect()->route('admin.coupons.index')->with('success', 'کد تخفیف ساخته شد.');
    }

    public function update(CouponRequest $request, Coupon $coupon)
    {
        $coupon->update($this->payload($request));
        AuditService::log('coupon.updated', $coupon);

        return redirect()->route('admin.coupons.index')->with('success', 'کد تخفیف به‌روزرسانی شد.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        AuditService::log('coupon.deleted', $coupon);

        return back()->with('info', 'کد تخفیف حذف شد.');
    }

    private function payload(CouponRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['first_order_only'] = $request->boolean('first_order_only');
        foreach (['starts_at', 'expires_at', 'max_discount', 'usage_limit', 'min_order'] as $k) {
            $data[$k] = ($data[$k] ?? null) === '' ? null : ($data[$k] ?? null);
        }

        return $data;
    }
}

<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\CookProfile;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CouponService
{
    /**
     * @throws ValidationException with a Persian reason when the code cannot be used
     */
    public function validate(?string $code, User $user, int $subtotal, ?CookProfile $cook = null): ?Coupon
    {
        $code = strtoupper(trim((string) $code));
        if ($code === '') {
            return null;
        }

        $coupon = Coupon::query()->where('code', $code)->first();

        if (! $coupon || ! $coupon->is_active) {
            $this->fail('کد تخفیف معتبر نیست.');
        }

        if ($coupon->starts_at?->isFuture()) {
            $this->fail('این کد تخفیف هنوز فعال نشده است.');
        }

        if ($coupon->expires_at?->isPast()) {
            $this->fail('این کد تخفیف منقضی شده است.');
        }

        if ($coupon->cook_id && (! $cook || $coupon->cook_id !== $cook->id)) {
            $this->fail('این کد تخفیف فقط برای آشپزخانهٔ مشخصی معتبر است.');
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            $this->fail('ظرفیت استفاده از این کد تخفیف تکمیل شده است.');
        }

        $userUsed = CouponUsage::query()->where('coupon_id', $coupon->id)->where('user_id', $user->id)->count();
        if ($userUsed >= $coupon->per_user_limit) {
            $this->fail('شما قبلاً از این کد تخفیف استفاده کرده‌اید.');
        }

        if ($coupon->first_order_only) {
            $hasOrders = Order::query()->where('user_id', $user->id)
                ->whereIn('status', array_map(fn (OrderStatus $s) => $s->value, OrderStatus::cases()))
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->exists();
            if ($hasOrders) {
                $this->fail('این کد تخفیف فقط برای اولین سفارش است.');
            }
        }

        if ($subtotal < $coupon->min_order) {
            $this->fail('حداقل سفارش برای این کد '.fa_price($coupon->min_order).' است.');
        }

        return $coupon;
    }

    public function recordUsage(Coupon $coupon, User $user, Order $order, int $discount): void
    {
        CouponUsage::query()->create([
            'coupon_id' => $coupon->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'discount' => $discount,
        ]);
        $coupon->increment('used_count');
    }

    /** @throws ValidationException */
    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['coupon' => $message]);
    }
}

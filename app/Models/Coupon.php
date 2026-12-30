<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'type', 'value', 'min_order', 'max_discount', 'usage_limit', 'per_user_limit', 'used_count', 'starts_at', 'expires_at', 'first_order_only', 'is_active', 'cook_id'])]
class Coupon extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'first_order_only' => 'boolean', 'starts_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    public function cook(): BelongsTo
    {
        return $this->belongsTo(CookProfile::class, 'cook_id');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    /** Discount amount for a given subtotal (tomans). */
    public function discountFor(int $subtotal): int
    {
        if ($subtotal < $this->min_order) {
            return 0;
        }

        $discount = $this->type === 'percent' ? (int) floor($subtotal * $this->value / 100) : (int) $this->value;

        if ($this->max_discount) {
            $discount = min($discount, (int) $this->max_discount);
        }

        return min($discount, $subtotal);
    }

    public function description(): string
    {
        $base = $this->type === 'percent' ? fa_num($this->value).'٪ تخفیف' : fa_price($this->value).' تخفیف';
        $parts = [$base];
        if ($this->min_order) {
            $parts[] = 'حداقل سفارش '.fa_price($this->min_order);
        }
        if ($this->max_discount && $this->type === 'percent') {
            $parts[] = 'حداکثر '.fa_price($this->max_discount);
        }
        if ($this->first_order_only) {
            $parts[] = 'فقط اولین سفارش';
        }

        return implode('، ', $parts);
    }
}

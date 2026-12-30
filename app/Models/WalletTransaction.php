<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'amount', 'type', 'balance_after', 'description', 'order_id', 'payment_id', 'admin_id'])]
class WalletTransaction extends Model
{
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'topup' => 'شارژ کیف پول',
            'payment' => 'پرداخت سفارش',
            'refund' => 'بازگشت وجه',
            'payout' => 'تسویهٔ آشپز',
            'points' => 'تبدیل امتیاز',
            'adjustment' => 'تعدیل توسط مدیریت',
            'cash_commission' => 'کسر کارمزد سفارش نقدی',
            default => $this->type,
        };
    }
}

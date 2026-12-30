<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['group_id', 'user_id', 'payable_type', 'payable_id', 'amount', 'driver', 'status', 'token', 'reference', 'card_pan', 'raw'])]
class Payment extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['raw' => 'array', 'paid_at' => 'datetime', 'amount' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->group_id ? Order::where('group_id', $this->group_id) : Order::whereRaw('1 = 0');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت موفق',
            'failed' => 'پرداخت ناموفق',
            'cancelled' => 'لغو شده',
            'refunded' => 'بازگشت داده شد',
            default => $this->status,
        };
    }
}

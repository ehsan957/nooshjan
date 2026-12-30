<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['cook_id', 'amount', 'status', 'method', 'sheba', 'card_number', 'orders_count', 'order_ids', 'note', 'processed_by', 'processed_at'])]
class Payout extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['order_ids' => 'array', 'processed_at' => 'datetime', 'amount' => 'integer'];
    }

    public function cook(): BelongsTo
    {
        return $this->belongsTo(CookProfile::class, 'cook_id');
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شد',
            'rejected' => 'رد شد',
            default => $this->status,
        };
    }
}

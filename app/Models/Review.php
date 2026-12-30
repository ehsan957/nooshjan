<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_id', 'user_id', 'cook_id', 'rating', 'food_rating', 'delivery_rating', 'packaging_rating', 'comment', 'reply', 'status', 'is_anonymous'])]
class Review extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_anonymous' => 'boolean', 'replied_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cook(): BelongsTo
    {
        return $this->belongsTo(CookProfile::class, 'cook_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'در انتظار تأیید',
            'approved' => 'تأیید شده',
            'rejected' => 'رد شده',
            default => $this->status,
        };
    }

    public function displayName(): string
    {
        return $this->is_anonymous ? 'کاربر نوش‌جان' : $this->user?->name ?? 'کاربر نوش‌جان';
    }
}

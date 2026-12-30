<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Services\Settings;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'group_id', 'number', 'user_id', 'cook_id', 'courier_id', 'status', 'delivery_mode', 'payment_method', 'payment_status',
    'subtotal', 'discount', 'delivery_fee', 'total', 'commission', 'cook_payout', 'coupon_code', 'address',
    'recipient_name', 'recipient_mobile', 'note', 'serve_date', 'ready_at', 'history',
    'accepted_at', 'ready_marked_at', 'courier_assigned_at', 'delivered_at', 'completed_at', 'cancelled_at', 'cancelled_by', 'cancel_reason',
    'paid_at', 'is_rated', 'cash_collected',
])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'history' => 'array',
            'address' => 'array',
            'serve_date' => 'date',
            'ready_at' => 'datetime',
            'accepted_at' => 'datetime',
            'ready_marked_at' => 'datetime',
            'courier_assigned_at' => 'datetime',
            'delivered_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'paid_at' => 'datetime',
            'is_rated' => 'boolean',
            'cash_collected' => 'boolean',
        ];
    }

    /** Always store serve_date as a plain Y-m-d string so exact-date comparisons work on every database. */
    protected function serveDate(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ? Carbon::parse($value)->toDateString() : null,
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cook(): BelongsTo
    {
        return $this->belongsTo(CookProfile::class, 'cook_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'group_id', 'group_id');
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }

    public function scopeForCook($query, CookProfile|int $cook)
    {
        return $query->where('cook_id', $cook instanceof CookProfile ? $cook->id : $cook);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', array_map(fn (OrderStatus $s) => $s->value, OrderStatus::active()));
    }

    public function scopeToday($query)
    {
        return $query->where('serve_date', today()->toDateString());
    }

    public function statusEnum(): OrderStatus
    {
        return OrderStatus::tryFrom($this->status) ?? OrderStatus::Pending;
    }

    public function statusLabel(): string
    {
        return $this->statusEnum()->label();
    }

    public function isPickup(): bool
    {
        return $this->delivery_mode === 'pickup';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isFinal(): bool
    {
        return $this->statusEnum()->isFinal();
    }

    public function isCancelled(): bool
    {
        return $this->statusEnum()->isCancelled();
    }

    public function canBeReviewed(): bool
    {
        return ! $this->is_rated && ! $this->isCancelled() && in_array($this->status, ['delivered', 'completed']);
    }

    public function needsCourier(): bool
    {
        return $this->delivery_mode === 'courier' && ! $this->courier_id && in_array($this->status, ['accepted', 'preparing', 'ready']);
    }

    public function quantity(): int
    {
        return (int) $this->items->sum('qty');
    }

    public function commissionRate(): float
    {
        return $this->cook?->commissionRate() ?? (float) Settings::get('commission_rate', 12);
    }

    public function url(): string
    {
        return route('orders.show', $this);
    }

    public function appendHistory(string $status, ?string $by, ?string $note = null): void
    {
        $history = $this->history ?? [];
        $history[] = [
            'status' => $status,
            'at' => now()->toDateTimeString(),
            'by' => $by,
            'note' => $note,
        ];
        $this->history = $history;
    }
}

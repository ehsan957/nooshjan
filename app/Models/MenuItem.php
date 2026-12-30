<?php

namespace App\Models;

use App\Support\Jalali;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A cook's offer: "N portions of this dish on this day, ready between ready_from and ready_until".
 */
#[Fillable([
    'cook_id', 'dish_id', 'serve_date', 'ready_from', 'ready_until', 'portions_total', 'portions_sold',
    'price', 'photo', 'note', 'status', 'is_recurring', 'repeat_days',
])]
class MenuItem extends Model
{
    protected function casts(): array
    {
        return [
            'serve_date' => 'date',
            'repeat_days' => 'array',
            'is_recurring' => 'boolean',
        ];
    }

    /** Always store serve_date as a plain Y-m-d string so exact-date comparisons work on every database. */
    protected function serveDate(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ? Carbon::parse($value)->toDateString() : null,
        );
    }

    public function cook(): BelongsTo
    {
        return $this->belongsTo(CookProfile::class, 'cook_id');
    }

    public function dish(): BelongsTo
    {
        return $this->belongsTo(Dish::class);
    }

    /** Orderable now (or in the future days ahead). */
    public function scopeLive($query)
    {
        return $query->where('status', 'available')
            ->where('is_recurring', false)
            ->where('serve_date', '>=', today()->toDateString())
            ->whereRaw('portions_sold < portions_total')
            ->where(function ($q) {
                $q->where('serve_date', '>', today()->toDateString())
                    ->orWhere(function ($q2) {
                        $q2->whereTime('ready_until', '>=', now()->format('H:i').':00');
                    });
            });
    }

    public function scopeForDate($query, string|Carbon $date)
    {
        return $query->where('serve_date', Carbon::parse($date)->toDateString());
    }

    public function scopeToday($query)
    {
        return $query->forDate(today());
    }

    public function remaining(): int
    {
        return max(0, (int) $this->portions_total - (int) $this->portions_sold);
    }

    public function menuItemIsLive(): bool
    {
        return $this->status === 'available' && ! $this->serve_date->isBefore(today()) && ! $this->isSoldOut() && ! $this->orderDeadlinePassed();
    }

    public function isSoldOut(): bool
    {
        return $this->remaining() === 0;
    }

    public function imageUrl(): string
    {
        return media_url($this->photo ?: ($this->dish?->images[0] ?? null), 'images/food.svg');
    }

    public function effectivePrice(): int
    {
        return $this->price ?: (int) ($this->dish?->price ?? 0);
    }

    public function readyAt(): Carbon
    {
        return Carbon::parse($this->serve_date->toDateString().' '.$this->ready_from);
    }

    /** Human friendly window "۱۳:۰۰ تا ۱۶:۰۰". */
    public function windowLabel(): string
    {
        return fa_time($this->ready_from).' تا '.fa_time($this->ready_until);
    }

    public function orderDeadlinePassed(): bool
    {
        return $this->serve_date->isToday() && now()->format('H:i:s') > $this->ready_until;
    }

    public function isRecurringToday(): bool
    {
        return $this->is_recurring && in_array(Jalali::dayIndex(today()), $this->repeat_days ?? [], true);
    }
}

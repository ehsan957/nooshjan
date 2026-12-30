<?php

namespace App\Models;

use App\Services\Settings;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'user_id', 'kitchen_name', 'slug', 'bio', 'logo', 'cover_image', 'national_id', 'sheba', 'card_number',
    'specialties', 'city_id', 'address', 'lat', 'lng', 'postal_code', 'delivery_modes', 'payment_methods',
    'delivery_fee', 'free_delivery_min', 'delivery_radius_km', 'min_order', 'preparation_minutes', 'commission_rate',
    'auto_accept', 'is_open', 'status', 'reject_reason', 'verified_at',
])]
class CookProfile extends Model
{
    protected function casts(): array
    {
        return [
            'delivery_modes' => 'array',
            'payment_methods' => 'array',
            'delivery_radius_km' => 'float',
            'commission_rate' => 'float',
            'rating_avg' => 'float',
            'auto_accept' => 'boolean',
            'is_open' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class, 'cook_id');
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'cook_id')->latest('serve_date');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'cook_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'cook_id')->latest();
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class, 'cook_id')->latest();
    }

    public function followers(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favorable');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeOpen($query)
    {
        return $query->where('is_open', true);
    }

    public function scopeVisible($query)
    {
        return $query->approved()->open();
    }

    public function logoUrl(): string
    {
        return media_url($this->logo, 'images/cook.svg');
    }

    public function coverUrl(): string
    {
        return media_url($this->cover_image, 'images/kitchen-cover.svg');
    }

    /** Delivery modes this cook accepts, limited to what the platform currently allows. */
    public function allowedDeliveryModes(): array
    {
        return array_values(array_intersect($this->delivery_modes ?? ['pickup'], Settings::get('delivery_modes', ['pickup', 'courier'])));
    }

    /** Payment methods this cook accepts, limited to what the platform currently allows. */
    public function allowedPaymentMethods(): array
    {
        $methods = $this->payment_methods ?? ['cash'];

        return array_values(array_intersect($methods, Settings::enabledPaymentMethods()));
    }

    public function commissionRate(): float
    {
        return $this->commission_rate ?? (float) Settings::get('commission_rate', 12);
    }

    public function url(): string
    {
        return route('cooks.show', $this);
    }

    public function isFollowedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->relationLoaded('followers')
            ? $this->followers->contains('user_id', $user->id)
            : $this->followers()->where('user_id', $user->id)->exists();
    }

    /** Today's live items (still orderable). */
    public function liveMenuItems()
    {
        return $this->menuItems()->live()->with('dish')->orderBy('ready_from');
    }

    public function specialtiesList(): array
    {
        return array_values(array_filter(array_map('trim', explode('،', (string) $this->specialties))));
    }
}

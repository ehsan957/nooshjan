<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'cook_id', 'category_id', 'name', 'slug', 'description', 'ingredients', 'allergens', 'dietary', 'spice_level',
    'images', 'price', 'calories', 'prep_minutes', 'serving_desc', 'is_active', 'status', 'reject_reason',
])]
class Dish extends Model
{
    protected function casts(): array
    {
        return [
            'images' => 'array',
            'allergens' => 'array',
            'dietary' => 'array',
            'is_active' => 'boolean',
            'rating_avg' => 'float',
            'approved_at' => 'datetime',
        ];
    }

    public function cook(): BelongsTo
    {
        return $this->belongsTo(CookProfile::class, 'cook_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)->latest('serve_date');
    }

    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favorable');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeVisible($query)
    {
        return $query->approved()->where('is_active', true);
    }

    public function coverUrl(): string
    {
        return media_url($this->images[0] ?? null, 'images/food.svg');
    }

    public function imageUrls(): array
    {
        $urls = array_map(fn ($p) => media_url($p, 'images/food.svg'), $this->images ?? []);

        return $urls ?: [media_url(null, 'images/food.svg')];
    }

    public function allergenLabels(): array
    {
        return $this->allergens ?? [];
    }

    public function dietaryLabels(): array
    {
        return array_map(fn ($k) => config("nooshjan.dietary.$k", $k), $this->dietary ?? []);
    }

    /** The orderable menu item for a given date (if any). */
    public function menuItemFor(?Carbon $date = null): ?MenuItem
    {
        $date ??= today();

        return $this->menuItems
            ->where('serve_date', $date->toDateString())
            ->where('status', 'available')
            ->sortBy('ready_from')
            ->first();
    }

    public function url(): string
    {
        return route('dishes.show', $this);
    }

    public function isFavoritedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->relationLoaded('favorites')
            ? $this->favorites->contains('user_id', $user->id)
            : $this->favorites()->where('user_id', $user->id)->exists();
    }
}

<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'mobile', 'password', 'avatar', 'status', 'city_id', 'notification_prefs', 'wallet_balance', 'loyalty_points'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $with = ['roles'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mobile_verified_at' => 'datetime',
            'last_active_at' => 'datetime',
            'password' => 'hashed',
            'notification_prefs' => 'array',
            'wallet_balance' => 'integer',
            'loyalty_points' => 'integer',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function cookProfile(): HasOne
    {
        return $this->hasOne(CookProfile::class);
    }

    public function courierProfile(): HasOne
    {
        return $this->hasOne(CourierProfile::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;

        if ($this->relationLoaded('roles')) {
            return $this->roles->contains(fn (Role $r) => in_array($r->code, $roles));
        }

        return $this->roles()->whereIn('code', $roles)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isCook(): bool
    {
        return $this->hasRole('cook') && $this->cookProfile?->status === 'approved';
    }

    public function isCourier(): bool
    {
        return $this->hasRole('courier') && $this->courierProfile?->status === 'approved';
    }

    public function assignRole(string $code): void
    {
        $role = Role::where('code', $code)->firstOrFail();
        $this->roles()->syncWithoutDetaching([$role->id]);
        $this->unsetRelation('roles');
    }

    public function removeRole(string $code): void
    {
        $role = Role::where('code', $code)->first();
        if ($role) {
            $this->roles()->detach($role->id);
            $this->unsetRelation('roles');
        }
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function initials(): string
    {
        return mb_substr(trim($this->name ?? '?'), 0, 1);
    }

    public function avatarUrl(): string
    {
        return media_url($this->avatar, 'images/avatar.svg');
    }

    public function notificationPref(string $key, bool $default = true): bool
    {
        $prefs = $this->notification_prefs ?? [];

        return array_key_exists($key, $prefs) ? (bool) $prefs[$key] : $default;
    }

    /** Orders that the user can still rate. */
    public function ratableOrders()
    {
        return $this->orders()->whereIn('status', ['delivered', 'completed'])->where('is_rated', false);
    }

    public function hasOrderedFrom(CookProfile $cook): bool
    {
        return $this->orders()->where('cook_id', $cook->id)->whereIn('status', array_map(fn (OrderStatus $s) => $s->value, OrderStatus::successful()))->exists();
    }

    protected function roleCodes(): Attribute
    {
        return Attribute::get(fn () => $this->roles->pluck('code')->all());
    }
}

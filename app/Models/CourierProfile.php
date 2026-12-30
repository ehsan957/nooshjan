<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'vehicle_type', 'plate_number', 'national_id', 'sheba', 'city_id', 'lat', 'lng', 'status', 'reject_reason', 'is_on_duty'])]
class CourierProfile extends Model
{
    protected function casts(): array
    {
        return ['is_on_duty' => 'boolean', 'rating_avg' => 'float', 'lat' => 'float', 'lng' => 'float', 'last_location_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'courier_id', 'user_id');
    }

    public function activeDeliveries()
    {
        return $this->orders()->whereIn('status', ['ready', 'on_the_way']);
    }

    public function vehicleLabel(): string
    {
        return config("nooshjan.vehicle_types.$this->vehicle_type", $this->vehicle_type);
    }
}

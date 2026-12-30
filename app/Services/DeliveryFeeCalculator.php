<?php

namespace App\Services;

use App\Models\CookProfile;

class DeliveryFeeCalculator
{
    /**
     * @return array{fee: int, distance_km: ?float, allowed: bool, reason: ?string}
     */
    public function calculate(CookProfile $cook, int $subtotal, ?array $address): array
    {
        $distance = $this->distanceKm($cook, $address);
        $maxKm = min((float) $cook->delivery_radius_km, (float) Settings::get('max_delivery_distance_km', 12));

        if ($distance !== null && $distance > $maxKm) {
            return ['fee' => 0, 'distance_km' => $distance, 'allowed' => false, 'reason' => 'فاصلهٔ شما تا این آشپزخانه بیشتر از محدودهٔ ارسال ('.fa_num(round($maxKm, 1)).' کیلومتر) است.'];
        }

        $base = $cook->delivery_fee ?: Settings::int('delivery_base_fee', 35000);
        $perKm = Settings::int('delivery_per_km_fee', 5000);
        $fee = $base + ($distance !== null ? (int) round($distance) * $perKm : 0);

        $freeFrom = $cook->free_delivery_min ?: Settings::int('free_delivery_min', 400000);
        if ($freeFrom > 0 && $subtotal >= $freeFrom) {
            $fee = 0;
        }

        return ['fee' => $fee, 'distance_km' => $distance, 'allowed' => true, 'reason' => null];
    }

    public function distanceKm(CookProfile $cook, ?array $address): ?float
    {
        $lat1 = $cook->lat;
        $lng1 = $cook->lng;
        $lat2 = $address['lat'] ?? null;
        $lng2 = $address['lng'] ?? null;

        if ($lat1 === null || $lng1 === null || $lat2 === null || $lng2 === null) {
            return null;
        }

        return $this->haversine((float) $lat1, (float) $lng1, (float) $lat2, (float) $lng2);
    }

    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earth * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}

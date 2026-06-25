<?php

namespace App\Services;

class GeoLocationService
{
    /**
     * Hitung jarak antara dua titik koordinat menggunakan formula Haversine (meter).
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lonDelta / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    public function isWithinOfficeRadius(float $userLat, float $userLon): array
    {
        $officeLat = (float) config('attendance.office_latitude');
        $officeLon = (float) config('attendance.office_longitude');
        $maxRadius = (float) config('attendance.office_radius_meters');

        $distance = $this->calculateDistance($userLat, $userLon, $officeLat, $officeLon);

        return [
            'allowed' => $distance <= $maxRadius,
            'distance' => $distance,
            'max_radius' => $maxRadius,
        ];
    }
}

<?php

namespace App\Services;

use App\Models\ServiceCenter;
use Illuminate\Support\Collection;

class ServiceCenterService
{
    /**
     * Calculate great-circle distance in kilometers using the Haversine formula.
     */
    public function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 1);
    }

    public function directionsUrl(?float $lat, ?float $lng, string $fallbackQuery): string
    {
        if ($lat !== null && $lng !== null) {
            return 'https://www.google.com/maps/dir/?api=1&destination='.$lat.','.$lng;
        }

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($fallbackQuery);
    }

    public function formatOpeningHours(mixed $openingHours): string
    {
        if (is_string($openingHours) && trim($openingHours) !== '') {
            return $openingHours;
        }

        if (is_array($openingHours) && ! empty($openingHours)) {
            if (isset($openingHours['jadwal'])) {
                return (string) $openingHours['jadwal'];
            }

            return collect($openingHours)
                ->map(fn ($hours, $day) => is_string($day) ? "{$day}: {$hours}" : (string) $hours)
                ->implode(' | ');
        }

        return 'Jam operasional belum tercantum';
    }

    /**
     * @param  array{q?: string|null, brand?: int|string|null, type?: string|null, lat?: float|null, lng?: float|null}  $filters
     * @return Collection<int, ServiceCenter>
     */
    public function search(array $filters): Collection
    {
        $query = ServiceCenter::with('brand')->where('is_active', true);

        if (! empty($filters['q'])) {
            $keyword = trim((string) $filters['q']);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('city', 'like', "%{$keyword}%")
                    ->orWhere('province', 'like', "%{$keyword}%")
                    ->orWhere('address', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            });
        }

        if (! empty($filters['brand'])) {
            $query->where('brand_id', $filters['brand']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        $centers = $query->orderBy('city')->orderBy('name')->get();

        $userLat = isset($filters['lat']) && is_numeric($filters['lat']) ? (float) $filters['lat'] : null;
        $userLng = isset($filters['lng']) && is_numeric($filters['lng']) ? (float) $filters['lng'] : null;

        if ($userLat !== null && $userLng !== null) {
            $centers = $centers->map(function (ServiceCenter $center) use ($userLat, $userLng) {
                if ($center->latitude !== null && $center->longitude !== null) {
                    $center->setAttribute(
                        'distance_km',
                        $this->haversineDistanceKm($userLat, $userLng, (float) $center->latitude, (float) $center->longitude)
                    );
                } else {
                    $center->setAttribute('distance_km', null);
                }

                return $center;
            })->sortBy(fn (ServiceCenter $center) => $center->getAttribute('distance_km') ?? PHP_FLOAT_MAX)->values();
        }

        return $centers;
    }

    /**
     * @param  Collection<int, ServiceCenter>  $centers
     * @return array<int, array<string, mixed>>
     */
    public function toMapMarkers(Collection $centers): array
    {
        return $centers->map(function (ServiceCenter $center) {
            $lat = $center->latitude !== null ? (float) $center->latitude : null;
            $lng = $center->longitude !== null ? (float) $center->longitude : null;

            return [
                'id' => $center->id,
                'name' => $center->name,
                'brand_name' => $center->brand?->name ?? 'Merek',
                'type' => $center->type,
                'type_label' => $center->type === 'official' ? 'Resmi (Official)' : 'Authorized',
                'address' => $center->address,
                'city' => $center->city,
                'province' => $center->province,
                'phone' => $center->phone,
                'latitude' => $lat,
                'longitude' => $lng,
                'distance_km' => $center->getAttribute('distance_km'),
                'opening_hours' => $this->formatOpeningHours($center->opening_hours),
                'directions_url' => $this->directionsUrl($lat, $lng, $center->name.' '.$center->address.' '.$center->city),
                'verification_source' => $center->verification_source,
                'verified_at' => $center->verified_at?->translatedFormat('d M Y'),
            ];
        })->values()->all();
    }
}

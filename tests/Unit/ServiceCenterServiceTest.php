<?php

namespace Tests\Unit;

use App\Models\Brand;
use App\Models\ServiceCenter;
use App\Services\ServiceCenterService;
use Illuminate\Support\Collection;
use Tests\TestCase;

class ServiceCenterServiceTest extends TestCase
{
    public function test_haversine_distance_calculates_jakarta_to_bandung_accurately(): void
    {
        $service = new ServiceCenterService;

        // Jakarta Pusat (-6.1751, 106.8650) ke Bandung (-6.9175, 107.6191) sekitar 117 km
        $distance = $service->haversineDistanceKm(-6.1751, 106.8650, -6.9175, 107.6191);

        $this->assertGreaterThan(100.0, $distance);
        $this->assertLessThan(140.0, $distance);
    }

    public function test_directions_url_uses_coordinates_when_available(): void
    {
        $service = new ServiceCenterService;

        $url = $service->directionsUrl(-6.23142, 106.81239, 'QCD Senopati');

        $this->assertSame('https://www.google.com/maps/dir/?api=1&destination=-6.23142,106.81239', $url);
    }

    public function test_to_map_markers_transforms_centers_cleanly(): void
    {
        $service = new ServiceCenterService;

        $brand = new Brand(['name' => 'Samsung']);
        $center = new ServiceCenter([
            'name' => 'Samsung Center Roxy',
            'type' => 'official',
            'address' => 'Jl. Hasyim Ashari',
            'city' => 'Jakarta Pusat',
            'latitude' => -6.16694,
            'longitude' => 106.80168,
            'opening_hours' => ['jadwal' => 'Senin - Minggu: 10:00 - 19:00'],
        ]);
        $center->id = 1;
        $center->setRelation('brand', $brand);

        $markers = $service->toMapMarkers(new Collection([$center]));

        $this->assertCount(1, $markers);
        $this->assertSame('Samsung', $markers[0]['brand_name']);
        $this->assertSame('Resmi (Official)', $markers[0]['type_label']);
        $this->assertSame('Senin - Minggu: 10:00 - 19:00', $markers[0]['opening_hours']);
    }
}

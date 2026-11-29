<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Services\ServiceCenterService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ServiceCenterController extends Controller
{
    public function __construct(
        private ServiceCenterService $serviceCenterService,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->query('q'),
            'brand' => $request->query('brand'),
            'type' => $request->query('type'),
            'lat' => $request->query('lat'),
            'lng' => $request->query('lng'),
        ];

        $allCenters = $this->serviceCenterService->search($filters);
        $mapMarkers = $this->serviceCenterService->toMapMarkers($allCenters);

        $perPage = 12;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedItems = $allCenters->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $centers = new LengthAwarePaginator(
            $pagedItems,
            $allCenters->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $hasUserCoords = is_numeric($filters['lat']) && is_numeric($filters['lng']);

        return view('service-centers.index', [
            'centers' => $centers,
            'brands' => $brands,
            'mapMarkers' => $mapMarkers,
            'hasUserCoords' => $hasUserCoords,
            'serviceCenterService' => $this->serviceCenterService,
        ]);
    }
}

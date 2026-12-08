<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\RepairGuide;
use App\Models\ServiceCenter;
use App\Models\Tool;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = DeviceCategory::where('is_active', true)
            ->withCount(['devices' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('id')
            ->get();

        $publishedGuideCounts = RepairGuide::where('status', 'published')
            ->join('devices', 'devices.id', '=', 'repair_guides.device_id')
            ->selectRaw('devices.device_category_id, COUNT(repair_guides.id) as total')
            ->groupBy('devices.device_category_id')
            ->pluck('total', 'device_category_id');

        $essentialSlugs = [
            'obeng-phillips-000',
            'opening-pick-plastik',
            'spudger-plastik',
            'isopropil-alkohol-99',
        ];

        $essentials = Tool::where('is_active', true)
            ->whereIn('slug', $essentialSlugs)
            ->withCount(['guides' => fn ($q) => $q->where('status', 'published')])
            ->get()
            ->sortBy(fn (Tool $tool) => array_search($tool->slug, $essentialSlugs, true))
            ->values();

        if ($essentials->isEmpty()) {
            $essentials = Tool::where('is_active', true)
                ->withCount(['guides' => fn ($q) => $q->where('status', 'published')])
                ->take(4)
                ->get();
        }

        $recentGuides = RepairGuide::where('status', 'published')
            ->with(['device.brand', 'device.category', 'problem', 'author'])
            ->withCount('steps')
            ->latest()
            ->take(3)
            ->get();

        $serviceCenterCount = ServiceCenter::where('is_active', true)->count();

        $popularDevices = Device::where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->whereHas('brand', fn ($q) => $q->where('is_active', true))
            ->with(['category', 'brand'])
            ->whereIn('slug', ['iphone-13', 'sony-playstation-5'])
            ->get();

        if ($popularDevices->isEmpty()) {
            $popularDevices = Device::where('is_active', true)
                ->whereHas('category', fn ($q) => $q->where('is_active', true))
                ->whereHas('brand', fn ($q) => $q->where('is_active', true))
                ->with(['category', 'brand'])
                ->take(2)
                ->get();
        }

        return view('welcome', compact(
            'categories',
            'publishedGuideCounts',
            'essentials',
            'recentGuides',
            'serviceCenterCount',
            'popularDevices'
        ));
    }
}

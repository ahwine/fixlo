<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\Tool;
use App\Models\TroubleshootingFlow;
use App\Services\ServiceCenterService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function __construct(
        private ServiceCenterService $serviceCenterService,
    ) {}

    public function index(): View
    {
        $categories = DeviceCategory::where('is_active', true)
            ->withCount(['devices' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('id')
            ->get();

        $brands = Brand::where('is_active', true)
            ->withCount(['devices' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        return view('devices.index', compact('categories', 'brands'));
    }

    public function category(string $category_slug, Request $request): View
    {
        $category = DeviceCategory::where('slug', $category_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $query = Device::where('device_category_id', $category->id)
            ->where('is_active', true)
            ->with(['brand', 'repairabilityScores']);

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->query('brand'));
        }

        $devices = $query->orderBy('name')->paginate(12)->withQueryString();
        $brands = Brand::where('is_active', true)
            ->whereHas('devices', fn ($q) => $q->where('device_category_id', $category->id)->where('is_active', true))
            ->orderBy('name')
            ->get();

        return view('devices.category', compact('category', 'devices', 'brands'));
    }

    public function brand(string $brand_slug): View
    {
        $brand = Brand::where('slug', $brand_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $devices = Device::where('brand_id', $brand->id)
            ->where('is_active', true)
            ->with(['category', 'repairabilityScores'])
            ->orderBy('name')
            ->paginate(12);

        return view('devices.brand', compact('brand', 'devices'));
    }

    public function show(string $device_slug): View
    {
        $device = Device::where('slug', $device_slug)
            ->where('is_active', true)
            ->with(['brand', 'category', 'repairabilityScores', 'problems' => fn ($q) => $q->where('problems.is_active', true)])
            ->firstOrFail();

        $problems = $device->problems;
        if ($problems->isEmpty()) {
            $problems = Problem::where('device_category_id', $device->device_category_id)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        $guides = RepairGuide::where('status', 'published')
            ->where('device_id', $device->id)
            ->with(['problem', 'author', 'tools'])
            ->withCount('steps')
            ->latest()
            ->get();

        $deviceTools = $guides
            ->pluck('tools')
            ->flatten()
            ->where('is_active', true)
            ->unique('id')
            ->values();

        $deviceToolIds = $deviceTools->pluck('id')->all();

        $essentialTools = $deviceTools->take(4);
        if ($essentialTools->count() < 4) {
            $fallbackTools = Tool::where('is_active', true)
                ->whereNotIn('id', $essentialTools->pluck('id'))
                ->orderBy('id')
                ->take(4 - $essentialTools->count())
                ->get();
            $essentialTools = $essentialTools->concat($fallbackTools);
        }

        $flows = TroubleshootingFlow::where('status', 'published')
            ->where(function ($q) use ($device) {
                $q->where('device_id', $device->id)
                    ->orWhere(function ($sub) use ($device) {
                        $sub->whereNull('device_id')
                            ->where('device_category_id', $device->device_category_id);
                    });
            })
            ->with('problem')
            ->withCount('questions')
            ->get()
            ->keyBy('problem_id');

        $overallScore = $device->overallRepairabilityScore();
        $serviceCenters = $device->brand_id
            ? $this->serviceCenterService->search(['brand' => $device->brand_id])->take(3)
            : collect();

        return view('devices.show', compact(
            'device',
            'problems',
            'guides',
            'flows',
            'overallScore',
            'serviceCenters',
            'essentialTools',
            'deviceToolIds'
        ));
    }
}

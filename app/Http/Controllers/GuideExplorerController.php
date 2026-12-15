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
use Illuminate\View\View;

class GuideExplorerController extends Controller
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

        $publishedGuideCounts = RepairGuide::where('status', 'published')
            ->join('devices', 'devices.id', '=', 'repair_guides.device_id')
            ->selectRaw('devices.device_category_id, COUNT(repair_guides.id) as total')
            ->groupBy('devices.device_category_id')
            ->pluck('total', 'device_category_id');

        $recentGuides = RepairGuide::where('status', 'published')
            ->with(['device.brand', 'device.category', 'author'])
            ->withCount('steps')
            ->latest()
            ->take(6)
            ->get();

        return view('guides.index', compact('categories', 'publishedGuideCounts', 'recentGuides'));
    }

    public function category(string $category_slug): View
    {
        $category = DeviceCategory::where('slug', $category_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $brands = Brand::where('is_active', true)
            ->whereHas('devices', fn ($q) => $q->where('device_category_id', $category->id)->where('is_active', true))
            ->withCount(['devices' => fn ($q) => $q->where('device_category_id', $category->id)->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $popularDevices = Device::where('device_category_id', $category->id)
            ->where('is_active', true)
            ->with(['brand', 'repairabilityScores'])
            ->withCount(['repairGuides' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->take(8)
            ->get();

        return view('guides.category', compact('category', 'brands', 'popularDevices'));
    }

    public function brand(string $category_slug, string $brand_slug): View
    {
        $category = DeviceCategory::where('slug', $category_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $brand = Brand::where('slug', $brand_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $allBrandDevices = Device::where('device_category_id', $category->id)
            ->where('brand_id', $brand->id)
            ->where('is_active', true)
            ->with(['repairabilityScores'])
            ->withCount(['repairGuides' => fn ($q) => $q->where('status', 'published')])
            ->orderByDesc('release_year')
            ->orderBy('name')
            ->get();

        $hasSeries = $allBrandDevices->contains(fn (Device $d) => ! empty($d->series) && ! empty($d->series_slug));

        $seriesGroups = collect();
        if ($hasSeries) {
            $seriesGroups = $allBrandDevices
                ->groupBy(fn (Device $d) => $d->series_slug ?: 'model-lainnya')
                ->map(function ($group, $seriesSlug) {
                    $first = $group->first();
                    $seriesName = $first->series ?: 'Model Lainnya';
                    $years = $group->pluck('release_year')->filter()->sort()->values();
                    $yearRange = $years->isEmpty()
                        ? null
                        : ($years->first() === $years->last() ? (string) $years->first() : $years->first() . ' - ' . $years->last());

                    return [
                        'name' => $seriesName,
                        'slug' => $seriesSlug,
                        'devices_count' => $group->count(),
                        'guides_count' => (int) $group->sum('repair_guides_count'),
                        'sample_image' => $group->first(fn (Device $d) => ! empty($d->image))?->image,
                        'sample_models' => $group->take(3)->pluck('name')->all(),
                        'year_range' => $yearRange,
                    ];
                })
                ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
                ->values();
        }

        $devices = Device::where('device_category_id', $category->id)
            ->where('brand_id', $brand->id)
            ->where('is_active', true)
            ->with(['repairabilityScores'])
            ->withCount(['repairGuides' => fn ($q) => $q->where('status', 'published')])
            ->orderByDesc('release_year')
            ->orderBy('name')
            ->paginate(24);

        return view('guides.brand', compact('category', 'brand', 'devices', 'hasSeries', 'seriesGroups'));
    }

    public function series(string $category_slug, string $brand_slug, string $series_slug): View
    {
        $category = DeviceCategory::where('slug', $category_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $brand = Brand::where('slug', $brand_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $query = Device::where('device_category_id', $category->id)
            ->where('brand_id', $brand->id)
            ->where('is_active', true)
            ->with(['repairabilityScores'])
            ->withCount(['repairGuides' => fn ($q) => $q->where('status', 'published')]);

        if ($series_slug === 'model-lainnya') {
            $query->whereNull('series_slug');
        } else {
            $query->where('series_slug', $series_slug);
        }

        $devices = $query
            ->orderByDesc('release_year')
            ->orderBy('name')
            ->paginate(24);

        abort_if($devices->isEmpty(), 404);

        $seriesName = $devices->first()->series ?: 'Model Lainnya';

        return view('guides.series', compact('category', 'brand', 'seriesName', 'series_slug', 'devices'));
    }

    public function model(string $category_slug, string $brand_slug, string $device_slug): View
    {
        $category = DeviceCategory::where('slug', $category_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $brand = Brand::where('slug', $brand_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $device = Device::where('slug', $device_slug)
            ->where('device_category_id', $category->id)
            ->where('brand_id', $brand->id)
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
        $serviceCenters = $this->serviceCenterService->search(['brand' => $brand->id])->take(3);

        return view('guides.model', compact(
            'category',
            'brand',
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

    public function essentials(): View
    {
        $tools = Tool::where('is_active', true)
            ->withCount(['guides' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->get();

        return view('essentials.index', compact('tools'));
    }

    public function essentialShow(string $tool_slug): View
    {
        $tool = Tool::where('slug', $tool_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $guides = $tool->guides()
            ->where('status', 'published')
            ->with(['device.brand', 'author'])
            ->withCount('steps')
            ->latest()
            ->get();

        $otherTools = Tool::where('is_active', true)
            ->where('id', '!=', $tool->id)
            ->orderBy('name')
            ->take(6)
            ->get();

        return view('essentials.show', compact('tool', 'guides', 'otherTools'));
    }
}

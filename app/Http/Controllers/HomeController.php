<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\RepairGuide;
use App\Models\ServiceCenter;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = DeviceCategory::where('is_active', true)
            ->withCount(['devices' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('id')
            ->get();

        $featuredDevices = Device::where('is_active', true)
            ->with(['brand', 'category', 'repairabilityScores'])
            ->latest()
            ->take(4)
            ->get();

        $recentGuides = RepairGuide::where('status', 'published')
            ->with(['device.brand', 'problem'])
            ->withCount('steps')
            ->latest()
            ->take(3)
            ->get();

        $brands = Brand::where('is_active', true)
            ->withCount(['devices' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $serviceCenterCount = ServiceCenter::where('is_active', true)->count();

        return view('welcome', compact('categories', 'featuredDevices', 'recentGuides', 'brands', 'serviceCenterCount'));
    }
}

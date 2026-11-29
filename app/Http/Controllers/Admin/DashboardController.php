<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\RepairGuide;
use App\Models\ServiceCenter;
use App\Models\TroubleshootingFlow;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'categories' => DeviceCategory::count(),
            'devices' => Device::count(),
            'guides' => RepairGuide::count(),
            'flows' => TroubleshootingFlow::count(),
            'service_centers' => ServiceCenter::count(),
            'users' => User::count(),
        ];

        $recentDevices = Device::with(['category', 'brand'])->latest()->take(5)->get();
        $recentGuides = RepairGuide::with('device')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentDevices', 'recentGuides'));
    }
}

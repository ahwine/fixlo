<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Part;
use App\Models\RepairGuide;
use App\Models\ServiceCenter;
use App\Models\Tool;
use App\Models\TroubleshootingFlow;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'categories' => DeviceCategory::count(),
            'brands' => Brand::count(),
            'devices' => Device::count(),
            'guides' => RepairGuide::count(),
            'published_guides' => RepairGuide::where('status', 'published')->count(),
            'pending_guides' => RepairGuide::where('status', 'pending')->count(),
            'community_guides' => RepairGuide::where('is_community', true)->count(),
            'flows' => TroubleshootingFlow::count(),
            'tools' => Tool::count(),
            'parts' => Part::count(),
            'service_centers' => ServiceCenter::count(),
            'users' => User::count(),
            'avg_guide_minutes' => (int) round((float) RepairGuide::avg('estimated_minutes')),
        ];

        $guidesByCategory = RepairGuide::query()
            ->join('devices', 'repair_guides.device_id', '=', 'devices.id')
            ->selectRaw('devices.device_category_id, count(*) as total')
            ->groupBy('devices.device_category_id')
            ->pluck('total', 'devices.device_category_id');

        $categoriesBreakdown = DeviceCategory::withCount(['devices', 'problems'])
            ->orderBy('name')
            ->get()
            ->map(function (DeviceCategory $cat) use ($guidesByCategory) {
                $cat->guides_count = (int) ($guidesByCategory[$cat->id] ?? 0);

                return $cat;
            });

        $rawStatuses = RepairGuide::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $guideStatusBreakdown = [
            ['key' => 'published', 'label' => 'Terbit (Published)', 'count' => (int) ($rawStatuses['published'] ?? 0), 'bar' => 'bg-[#11161d]', 'hex' => '#11161d'],
            ['key' => 'pending', 'label' => 'Menunggu Tinjauan', 'count' => (int) ($rawStatuses['pending'] ?? 0), 'bar' => 'bg-[#ffad20]', 'hex' => '#ffad20'],
            ['key' => 'rejected', 'label' => 'Perlu Revisi', 'count' => (int) ($rawStatuses['rejected'] ?? 0), 'bar' => 'bg-rose-700', 'hex' => '#be123c'],
            ['key' => 'draft', 'label' => 'Draf & Arsip', 'count' => (int) (($rawStatuses['draft'] ?? 0) + ($rawStatuses['archived'] ?? 0)), 'bar' => 'bg-[#64748b]', 'hex' => '#64748b'],
        ];

        $rawDifficulties = RepairGuide::selectRaw('difficulty, count(*) as total, round(avg(estimated_minutes)) as avg_min')
            ->groupBy('difficulty')
            ->get()
            ->keyBy('difficulty');

        $guideDifficultyBreakdown = [
            ['key' => 'easy', 'label' => 'Mudah', 'count' => (int) ($rawDifficulties['easy']->total ?? 0), 'avg_min' => (int) ($rawDifficulties['easy']->avg_min ?? 0), 'bar' => 'bg-emerald-700', 'hex' => '#047857'],
            ['key' => 'moderate', 'label' => 'Sedang', 'count' => (int) ($rawDifficulties['moderate']->total ?? 0), 'avg_min' => (int) ($rawDifficulties['moderate']->avg_min ?? 0), 'bar' => 'bg-[#ffad20]', 'hex' => '#ffad20'],
            ['key' => 'advanced', 'label' => 'Sulit', 'count' => (int) ($rawDifficulties['advanced']->total ?? 0), 'avg_min' => (int) ($rawDifficulties['advanced']->avg_min ?? 0), 'bar' => 'bg-[#11161d]', 'hex' => '#11161d'],
        ];

        $pendingGuides = RepairGuide::where('status', 'pending')
            ->with(['device.brand', 'author'])
            ->withCount(['steps', 'tools'])
            ->latest()
            ->take(5)
            ->get();

        $recentDevices = Device::with(['category', 'brand'])->latest()->take(5)->get();

        $recentGuides = RepairGuide::with(['device.brand', 'author'])
            ->withCount(['steps', 'tools'])
            ->latest()
            ->take(6)
            ->get();

        $timelineEvents = collect()
            ->concat($recentGuides->take(3)->map(fn (RepairGuide $g) => [
                'type' => 'guide',
                'badge' => $g->status === 'pending' ? 'Moderasi Panduan' : 'Panduan Servis',
                'title' => $g->title,
                'meta' => ($g->device?->name ?? 'Perangkat Umum').' · '.($g->author?->name ?? 'Tim Fixlo'),
                'url' => route('admin.guides.edit', $g->id),
                'timestamp' => $g->updated_at ?? $g->created_at,
            ]))
            ->concat($recentDevices->take(2)->map(fn (Device $d) => [
                'type' => 'device',
                'badge' => 'Model Perangkat',
                'title' => $d->name,
                'meta' => ($d->brand?->name ?? '-').' · '.($d->category?->name ?? '-'),
                'url' => route('admin.devices.edit', $d->id),
                'timestamp' => $d->updated_at ?? $d->created_at,
            ]))
            ->concat(ServiceCenter::with('brand')->latest()->take(2)->get()->map(fn (ServiceCenter $sc) => [
                'type' => 'service_center',
                'badge' => 'Service Center',
                'title' => $sc->name,
                'meta' => ($sc->brand?->name ?? '-').' · '.$sc->city,
                'url' => route('admin.service-centers.edit', $sc->id),
                'timestamp' => $sc->updated_at ?? $sc->created_at,
            ]))
            ->sortByDesc('timestamp')
            ->take(6)
            ->values();

        return view('admin.dashboard', compact(
            'stats',
            'categoriesBreakdown',
            'guideStatusBreakdown',
            'guideDifficultyBreakdown',
            'pendingGuides',
            'recentDevices',
            'recentGuides',
            'timelineEvents'
        ));
    }
}

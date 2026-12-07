<?php

namespace App\Http\Controllers;

use App\Models\DeviceCategory;
use App\Models\RepairGuide;
use App\Services\ServiceCenterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RepairGuideController extends Controller
{
    public function __construct(
        private ServiceCenterService $serviceCenterService,
    ) {}

    public function index(Request $request): View
    {
        $query = RepairGuide::where('status', 'published')
            ->with(['device.brand', 'device.category', 'problem', 'author'])
            ->withCount('steps');

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->query('difficulty'));
        }

        if ($request->filled('category')) {
            $categoryId = $request->query('category');
            $query->whereHas('device', fn ($q) => $q->where('device_category_id', $categoryId));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($sub) use ($term) {
                $sub->where('title', 'like', "%{$term}%")
                    ->orWhere('summary', 'like', "%{$term}%");
            });
        }

        $guides = $query->latest()->paginate(12)->withQueryString();
        $categories = DeviceCategory::where('is_active', true)->orderBy('name')->get();

        return view('repair-guides.index', compact('guides', 'categories'));
    }

    public function show(string $guide_slug): View
    {
        $guide = RepairGuide::where('slug', $guide_slug)
            ->with(['device.brand', 'device.category', 'problem', 'author', 'steps', 'tools', 'parts'])
            ->firstOrFail();

        $user = Auth::user();
        $canPreviewUnpublished = $user && ($user->role === 'admin' || $guide->user_id === $user->id);

        if ($guide->status !== 'published' && ! $canPreviewUnpublished) {
            abort(404);
        }

        $relatedGuides = RepairGuide::where('status', 'published')
            ->where('id', '!=', $guide->id)
            ->when($guide->device_id, fn ($q) => $q->where('device_id', $guide->device_id))
            ->with('device')
            ->take(3)
            ->get();

        $serviceCenters = $this->serviceCenterService
            ->search(['brand' => $guide->device?->brand_id])
            ->take(4);

        $isSaved = $user
            ? $user->savedGuides()->where('repair_guide_id', $guide->id)->exists()
            : false;

        $canEdit = $user && ($user->role === 'admin' || $guide->user_id === $user->id);

        return view('repair-guides.show', compact(
            'guide',
            'relatedGuides',
            'serviceCenters',
            'isSaved',
            'canEdit'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Part;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\ServiceCenter;
use App\Models\Tool;
use App\Models\TroubleshootingFlow;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));

        $devices = collect();
        $guides = collect();
        $flows = collect();
        $problems = collect();
        $tools = collect();
        $parts = collect();
        $centers = collect();

        if ($query !== '') {
            $devices = Device::where('is_active', true)
                ->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('model_number', 'like', "%{$query}%")
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$query}%"));
                })
                ->with(['brand', 'category'])
                ->take(12)
                ->get();

            $guides = RepairGuide::where('status', 'published')
                ->where(function ($sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                        ->orWhere('summary', 'like', "%{$query}%");
                })
                ->with('device')
                ->take(10)
                ->get();

            $flows = TroubleshootingFlow::where('status', 'published')
                ->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                })
                ->with(['device', 'deviceCategory'])
                ->take(10)
                ->get();

            $problems = Problem::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->with('category')
                ->take(8)
                ->get();

            $tools = Tool::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->take(8)
                ->get();

            $parts = Part::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->take(8)
                ->get();

            $centers = ServiceCenter::where('is_active', true)
                ->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('city', 'like', "%{$query}%");
                })
                ->with('brand')
                ->take(6)
                ->get();
        }

        return view('search.index', compact(
            'query',
            'devices',
            'guides',
            'flows',
            'problems',
            'tools',
            'parts',
            'centers'
        ));
    }
}

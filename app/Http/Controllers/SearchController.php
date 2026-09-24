<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\RepairGuide;
use App\Models\TroubleshootingFlow;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        
        $devices = collect();
        $guides = collect();
        $flows = collect();

        if ($query) {
            $devices = Device::where('name', 'like', "%{$query}%")
                ->orWhere('model_number', 'like', "%{$query}%")
                ->with('brand')
                ->take(10)
                ->get();
                
            $guides = RepairGuide::where('title', 'like', "%{$query}%")
                ->take(10)
                ->get();
                
            $flows = TroubleshootingFlow::where('name', 'like', "%{$query}%")
                ->take(10)
                ->get();
        }
        
        return view('search.index', compact('query', 'devices', 'guides', 'flows'));
    }
}

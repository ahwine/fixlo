<?php

namespace App\Http\Controllers;

use App\Models\RepairGuide;
use Illuminate\Http\Request;

class RepairGuideController extends Controller
{
    public function index()
    {
        $guides = RepairGuide::with(['device', 'problem'])->paginate(15);
        return view('repair-guides.index', compact('guides'));
    }

    public function show($guide_slug)
    {
        $guide = RepairGuide::where('slug', $guide_slug)
            ->with(['device.brand', 'problem', 'steps', 'tools', 'parts'])
            ->firstOrFail();
            
        return view('repair-guides.show', compact('guide'));
    }
}

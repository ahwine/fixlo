<?php

namespace App\Http\Controllers;

use App\Models\TroubleshootingFlow;
use Illuminate\Http\Request;

class TroubleshootController extends Controller
{
    public function index()
    {
        $flows = TroubleshootingFlow::with('deviceCategory', 'device')->paginate(15);
        return view('troubleshoot.index', compact('flows'));
    }

    public function flow($flow_slug, Request $request)
    {
        $flow = TroubleshootingFlow::where('slug', $flow_slug)
            ->with(['questions' => function($q) {
                $q->with('options');
            }])
            ->firstOrFail();
            
        $device_id = $request->query('device');
        
        return view('troubleshoot.flow', compact('flow', 'device_id'));
    }

    public function process($flow_slug, Request $request)
    {
        // Simple mock logic for processing
        $flow = TroubleshootingFlow::where('slug', $flow_slug)->firstOrFail();
        
        // Find a random result for this flow, or create a mock one if none exists
        $result = $flow->results()->first();
        
        if ($result) {
            return redirect('/troubleshoot/f/' . $flow_slug . '/result/' . $result->id);
        }
        
        return back()->with('error', 'No troubleshooting result matched your answers.');
    }

    public function result($flow_slug, $result_id)
    {
        $flow = TroubleshootingFlow::where('slug', $flow_slug)->firstOrFail();
        $result = \App\Models\TroubleshootingResult::where('id', $result_id)
            ->with(['guides.steps', 'guides.tools', 'guides.parts'])
            ->firstOrFail();
            
        return view('troubleshoot.result', compact('flow', 'result'));
    }
}

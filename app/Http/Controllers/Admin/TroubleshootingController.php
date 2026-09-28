<?php

namespace App\Http\Controllers\Admin;

use App\Models\TroubleshootingFlow;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TroubleshootingController extends Controller
{
    public function index()
    {
        $items = TroubleshootingFlow::paginate(10);
        return view('admin.troubleshoot.index', compact('items'));
    }

    public function create()
    {
        return view('admin.troubleshoot.create');
    }

    public function store(Request $request)
    {
        // Simple logic for testing
        TroubleshootingFlow::create($request->all());
        return redirect()->route('admin.troubleshoot.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = TroubleshootingFlow::findOrFail($id);
        return view('admin.troubleshoot.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = TroubleshootingFlow::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.troubleshoot.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        TroubleshootingFlow::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.troubleshoot.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin.troubleshoot.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        TroubleshootingFlow::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}

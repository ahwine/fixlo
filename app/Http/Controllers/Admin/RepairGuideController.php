<?php

namespace App\Http\Controllers\Admin;

use App\Models\RepairGuide;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RepairGuideController extends Controller
{
    public function index()
    {
        $items = RepairGuide::paginate(10);
        return view('admin.guides.index', compact('items'));
    }

    public function create()
    {
        return view('admin.guides.create');
    }

    public function store(Request $request)
    {
        // Simple logic for testing
        RepairGuide::create($request->all());
        return redirect()->route('admin.guides.index')->with('success', 'Created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $item = RepairGuide::findOrFail($id);
        return view('admin.guides.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = RepairGuide::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.guides.index')->with('success', 'Updated successfully.');
    }

    public function destroy($id)
    {
        RepairGuide::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.guides.create');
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
        return view('admin.guides.edit');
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
        RepairGuide::findOrFail($id)->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}
